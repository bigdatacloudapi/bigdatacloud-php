<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * GET client for https://api-bdc.net. The API key is sent in the x-bdc-key header.
 */
class HttpClient
{
    public const DEFAULT_BASE_URL = 'https://api-bdc.net';
    public const DEFAULT_TIMEOUT_SECONDS = 30;
    public const DEFAULT_MAX_RETRIES = 2;

    private readonly Transport $transport;
    private readonly \Closure $sleeper;

    /**
     * @param callable(int): void|null $sleeper Receives a delay in microseconds. Tests pass a no-op.
     */
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        private readonly int $timeoutSeconds = self::DEFAULT_TIMEOUT_SECONDS,
        private readonly int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?Transport $transport = null,
        ?callable $sleeper = null,
    ) {
        $this->transport = $transport ?? new CurlTransport();
        $this->sleeper = $sleeper !== null
            ? \Closure::fromCallable($sleeper)
            : static function (int $microseconds): void {
                usleep($microseconds);
            };
    }

    public static function userAgent(): string
    {
        return 'bigdatacloud-php/' . BigDataCloudClient::VERSION . ' (PHP ' . PHP_VERSION . ')';
    }

    /**
     * @param array<string, string|int|float|bool> $params
     * @return array<string, mixed>|list<mixed>
     */
    public function get(string $path, array $params = []): array
    {
        $path = $this->normalisePath($path);
        $url = $this->buildUrl($path, $params);
        $headers = $this->headerLines();
        $attempt = 0;

        while (true) {
            $response = $this->transport->request('GET', $url, $headers, $this->timeoutSeconds);
            $retryable = $response->networkError !== null
                || $response->status === 0
                || in_array($response->status, [500, 502, 503, 504], true);

            if ($retryable) {
                if ($attempt >= $this->maxRetries) {
                    if ($response->networkError !== null || $response->status === 0) {
                        throw BigDataCloudException::network(
                            $path,
                            $response->networkError ?? 'The request failed.',
                            $this->apiKey,
                        );
                    }
                    throw BigDataCloudException::http($response->status, $response->body, $path, $this->apiKey);
                }
                $this->backoff($attempt);
                $attempt++;
                continue;
            }

            if ($response->status < 200 || $response->status >= 300) {
                throw BigDataCloudException::http($response->status, $response->body, $path, $this->apiKey);
            }

            try {
                $decoded = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
            } catch (\JsonException) {
                throw new BigDataCloudException(
                    "Server: Could not decode the response from '$path'.",
                    ErrorKind::Server,
                    $response->status,
                    BigDataCloudException::redact($response->body, $this->apiKey) ?? '',
                    null,
                    $path,
                );
            }

            if (!is_array($decoded)) {
                throw new BigDataCloudException(
                    "Server: Unexpected response from '$path'.",
                    ErrorKind::Server,
                    $response->status,
                    BigDataCloudException::redact($response->body, $this->apiKey) ?? '',
                    null,
                    $path,
                );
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
            'x-bdc-key: ' . $this->apiKey,
        ];
    }

    /**
     * @param array<string, string|int|float|bool> $params
     */
    private function buildUrl(string $path, array $params): string
    {
        if (array_key_exists('key', $params)) {
            throw BigDataCloudException::configuration(
                'Pass the API key to the client constructor. It is sent as a request header.'
            );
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

        return $path;
    }

    private function backoff(int $attempt): void
    {
        $baseMs = min(10_000, 200 * (2 ** $attempt));
        $jitterMs = random_int(0, 100);
        ($this->sleeper)(($baseMs + $jitterMs) * 1000);
    }
}
