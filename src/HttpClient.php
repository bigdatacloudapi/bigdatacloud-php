<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * Lightweight cURL-based HTTP client.
 * Thread-safe — each request creates its own cURL handle.
 */
class HttpClient
{
    private const DEFAULT_TIMEOUT = 30;

    /**
     * SDK version. Bump alongside the git tag when releasing.
     */
    public const VERSION = '1.0.1';

    /**
     * User-Agent identifying official SDK traffic to BigDataCloud,
     * e.g. "bigdatacloud-php/1.0.1 (PHP 8.3.0)".
     */
    public static function userAgent(): string
    {
        return 'bigdatacloud-php/' . self::VERSION . ' (PHP ' . PHP_VERSION . ')';
    }

    /**
     * Extract the API's own "description" field from an error payload.
     * BigDataCloud REST errors are shaped: {"status":403,"description":"..."}
     */
    private static function describeError(string $body): ?string
    {
        if ($body === '') {
            return null;
        }
        $parsed = json_decode($body, true);
        if (is_array($parsed)
            && isset($parsed['description'])
            && is_string($parsed['description'])
            && $parsed['description'] !== ''
        ) {
            return $parsed['description'];
        }
        return null;
    }

    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeout = self::DEFAULT_TIMEOUT,
    ) {}

    /**
     * Execute a GET request and return the decoded JSON body as an array.
     *
     * @throws BigDataCloudException on HTTP error or cURL failure.
     */
    public function get(string $endpoint, array $params): array
    {
        $url = $this->baseUrl . $endpoint . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_USERAGENT      => self::userAgent(),
            CURLOPT_ENCODING       => '', // accept all supported encodings (gzip, deflate)
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $body = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        unset($ch); // curl_close() deprecated since PHP 8.5; GC handles cleanup

        if ($body === false) {
            throw new BigDataCloudException("cURL error: $error");
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            $description = self::describeError((string) $body);
            $message = $description !== null
                ? "BigDataCloud API error $httpCode on '$endpoint': $description"
                : "BigDataCloud API error $httpCode on '$endpoint'.";

            throw new BigDataCloudException(
                $message,
                $httpCode,
                (string) $body,
                $description,
            );
        }

        try {
            $data = json_decode((string) $body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new BigDataCloudException(
                "Could not decode the response from '$endpoint'. " .
                'The API returned a payload that was not valid JSON.',
                $httpCode,
                (string) $body,
            );
        }

        if (!is_array($data)) {
            throw new BigDataCloudException("Unexpected response format from '$endpoint'.");
        }

        return $data;
    }
}
