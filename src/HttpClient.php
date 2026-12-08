<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * GET client for https://api-bdc.net. The API key is sent in the x-bdc-key header.
 *
 * The key is stored so that print_r, var_dump, and var_export do not reveal it.
 * Integer counts other than the decimal-string fields assume a 64-bit PHP build.
 */
class HttpClient
{
    public const DEFAULT_BASE_URL = 'https://api-bdc.net';
    public const DEFAULT_TIMEOUT_SECONDS = 30;
    public const DEFAULT_MAX_RETRIES = 2;

    /**
     * The 26 public endpoints. Nothing else is requested.
     *
     * @var list<string>
     */
    private const PUBLIC_PATHS = [
        '/data/ip-geolocation',
        '/data/ip-geolocation-with-confidence',
        '/data/ip-geolocation-full',
        '/data/country-by-ip',
        '/data/country-info',
        '/data/hazard-report',
        '/data/user-risk',
        '/data/asn-info',
        '/data/network-by-ip',
        '/data/timezone-by-ip',
        '/data/timezone-info',
        '/data/user-agent-info',
        '/data/asn-info-full',
        '/data/asn-info-receiving-from',
        '/data/asn-info-transit-to',
        '/data/asn-rank-list',
        '/data/prefixes-list',
        '/data/address-space-stats-ipv4',
        '/data/network-by-cidr',
        '/data/tor-exit-nodes-list',
        '/data/reverse-geocode',
        '/data/reverse-geocode-with-timezone',
        '/data/timezone-by-location',
        '/data/phone-number-validate',
        '/data/phone-number-validate-by-ip',
        '/data/email-verify',
    ];

    private readonly \SensitiveParameterValue $apiKey;
    private readonly Transport $transport;
    private readonly \Closure $sleeper;

    /**
     * @param callable(int): void|null $sleeper Receives a delay in microseconds. Tests pass a no-op.
     */
    public function __construct(
        #[\SensitiveParameter]
        string $apiKey,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        private readonly int $timeoutSeconds = self::DEFAULT_TIMEOUT_SECONDS,
        private readonly int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?Transport $transport = null,
        ?callable $sleeper = null,
    ) {
        $this->apiKey = new \SensitiveParameterValue($apiKey);
        $this->transport = $transport ?? new CurlTransport();
        $this->sleeper = $sleeper !== null
            ? \Closure::fromCallable($sleeper)
            : static function (int $microseconds): void {
                usleep($microseconds);
            };
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'baseUrl' => $this->baseUrl,
            'timeoutSeconds' => $this->timeoutSeconds,
            'maxRetries' => $this->maxRetries,
            'apiKey' => '[redacted]',
        ];
    }

    public static function userAgent(): string
    {
        return 'bigdatacloud-php/' . BigDataCloudClient::VERSION . ' (PHP ' . PHP_VERSION . ')';
    }

    /**
     * @param array<string, string|int|float|bool> $params
     * @return array<string, mixed>
     */
    public function get(string $path, array $params = []): array
    {
        $path = $this->normalisePath($path);
        $url = $this->buildUrl($path, $params);
        $headers = $this->headerLines();
        $attempt = 0;

        while (true) {
            $response = $this->transport->request('GET', $url, $headers, $this->timeoutSeconds);

            if ($response->status >= 300 && $response->status < 400) {
                $this->throwRedirect($path, $response->status, $this->safe($response->body));
            }

            $retryable = $response->networkError !== null
                || $response->status === 0
                || ($response->status >= 500 && $response->status <= 599);

            if ($retryable) {
                if ($attempt >= $this->maxRetries) {
                    if ($response->networkError !== null || $response->status === 0) {
                        $this->throwNetwork($path, $this->safe($response->networkError ?? 'The request failed.'));
                    }
                    $prepared = $this->prepare($response->status, $response->body);
                    $this->throwDescribed($prepared['kind'], $response->status, $path, $prepared['body'], $prepared['description']);
                }
                $this->backoff($attempt);
                $attempt++;
                continue;
            }

            if ($response->status < 200 || $response->status >= 300) {
                $prepared = $this->prepare($response->status, $response->body);
                $this->throwDescribed($prepared['kind'], $response->status, $path, $prepared['body'], $prepared['description']);
            }

            try {
                $decoded = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
            } catch (\JsonException) {
                $this->throwUndecodable($path, $response->status, $this->safe($response->body));
            }

            if (!is_array($decoded) || array_is_list($decoded)) {
                $this->throwUndecodable($path, $response->status, $this->safe($response->body));
            }

            return $decoded;
        }
    }

    /**
     * @return list<string>
     */
    private function headerLines(): array
    {
        return [
            'Accept: application/json',
            'User-Agent: ' . self::userAgent(),
            'x-bdc-key: ' . $this->key(),
        ];
    }

    /**
     * @param array<string, string|int|float|bool> $params
     */
    private function buildUrl(string $path, array $params): string
    {
        foreach ($params as $name => $unused) {
            if (strcasecmp((string) $name, 'key') === 0) {
                throw BigDataCloudException::configuration(
                    'Pass the API key to the client constructor. It is sent as a request header.'
                );
            }
        }

        $parts = [];
        foreach ($params as $name => $value) {
            $parts[] = rawurlencode((string) $name) . '=' . rawurlencode(self::encodeValue($value));
        }
        $query = implode('&', $parts);

        return $this->baseUrl . $path . ($query === '' ? '' : '?' . $query);
    }

    public static function encodeValue(string|int|float|bool $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_int($value)) {
            return (string) $value;
        }
        if (is_float($value)) {
            if (!is_finite($value)) {
                throw BigDataCloudException::configuration('A numeric parameter is not finite.');
            }
            $encoded = rtrim(rtrim(sprintf('%.8F', $value), '0'), '.');
            if ($encoded === '' || $encoded === '-') {
                return '0';
            }

            return $encoded;
        }

        return $value;
    }

    private function normalisePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        if (!str_starts_with($path, '/data/')) {
            throw BigDataCloudException::configuration('Only paths under /data/ are accepted.');
        }
        if (preg_match('#^/data/[A-Za-z0-9][A-Za-z0-9._/-]*$#', $path) !== 1 || str_contains($path, '..')) {
            throw BigDataCloudException::configuration('The request path is not valid.');
        }
        if (!in_array($path, self::PUBLIC_PATHS, true)) {
            throw BigDataCloudException::configuration('Only the public BigDataCloud endpoints are accepted.');
        }

        return $path;
    }

    private function backoff(int $attempt): void
    {
        $baseMs = min(10_000, 200 * (2 ** $attempt));
        $jitterMs = random_int(0, 100);
        ($this->sleeper)(($baseMs + $jitterMs) * 1000);
    }

    private function key(): string
    {
        return $this->apiKey->getValue();
    }

    private function safe(string $text): string
    {
        return BigDataCloudException::redact($text, $this->key()) ?? '';
    }

    /**
     * @return array{kind: ErrorKind, body: string, description: ?string}
     */
    private function prepare(int $status, string $body): array
    {
        $description = BigDataCloudException::description($body);

        return [
            'kind' => BigDataCloudException::kindForStatus($status, $description),
            'body' => $this->safe($body),
            'description' => BigDataCloudException::redact($description, $this->key()),
        ];
    }

    private function throwNetwork(string $path, string $safeDetail): never
    {
        throw new BigDataCloudException(
            "Network: The request to '$path' failed" . ($safeDetail !== '' ? ': ' . $safeDetail : '.'),
            ErrorKind::Network,
            0,
            '',
            null,
            $path,
        );
    }

    private function throwRedirect(string $path, int $status, string $safeBody): never
    {
        throw new BigDataCloudException(
            "Server: unexpected redirect from '$path'.",
            ErrorKind::Server,
            $status,
            $safeBody,
            null,
            $path,
        );
    }

    private function throwUndecodable(string $path, int $status, string $safeBody): never
    {
        throw new BigDataCloudException(
            "Server: Could not decode the response from '$path'.",
            ErrorKind::Server,
            $status,
            $safeBody,
            null,
            $path,
        );
    }

    private function throwDescribed(
        ErrorKind $kind,
        int $status,
        string $path,
        string $safeBody,
        ?string $safeDescription,
    ): never {
        $detail = $safeDescription !== null && $safeDescription !== ''
            ? ': ' . $safeDescription
            : '.';
        throw new BigDataCloudException(
            $kind->value . ": BigDataCloud API error $status on '$path'$detail",
            $kind,
            $status,
            $safeBody,
            $safeDescription,
            $path,
        );
    }
}
