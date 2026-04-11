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
            throw new BigDataCloudException(
                "BigDataCloud API error $httpCode on '$endpoint'.",
                $httpCode,
                (string) $body,
            );
        }

        $data = json_decode((string) $body, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($data)) {
            throw new BigDataCloudException("Unexpected response format from '$endpoint'.");
        }

        return $data;
    }
}
