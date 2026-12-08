<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * cURL transport. One handle is kept for the life of this instance so later
 * requests reuse the connection and the TLS session. Redirects are not followed,
 * so the API key header stays on the original host.
 */
final class CurlTransport implements Transport
{
    private ?\CurlHandle $handle = null;

    public function request(string $method, string $url, array $headers, int $timeoutSeconds): TransportResponse
    {
        $handle = $this->handle();
        if ($handle === null) {
            return TransportResponse::network('Could not start the request.');
        }

        $userAgent = 'bigdatacloud-php';
        foreach ($headers as $line) {
            if (stripos($line, 'User-Agent:') === 0) {
                $userAgent = trim(substr($line, strlen('User-Agent:')));
            }
        }

        curl_setopt_array($handle, [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPGET => $method === 'GET',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => $timeoutSeconds,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_ENCODING => '',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_FORBID_REUSE => false,
            CURLOPT_FRESH_CONNECT => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        ]);

        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);

        if ($body === false || $status === 0) {
            return TransportResponse::network($error !== '' ? $error : 'The request failed.');
        }

        return new TransportResponse($status, (string) $body);
    }

    public function __destruct()
    {
        if ($this->handle !== null) {
            curl_close($this->handle);
            $this->handle = null;
        }
    }

    private function handle(): ?\CurlHandle
    {
        if ($this->handle === null) {
            $handle = curl_init();
            if ($handle === false) {
                return null;
            }
            $this->handle = $handle;
        }

        return $this->handle;
    }
}
