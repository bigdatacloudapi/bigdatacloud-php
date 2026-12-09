<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * cURL transport. One handle is kept for this process so later requests reuse
 * the connection and the TLS session. After a fork the handle is dropped and
 * created again, because the parent and child must not share it.
 * Redirects are not followed, so the API key header stays on the original host.
 * CURLOPT_TIMEOUT covers the whole attempt, including reading the body.
 */
final class CurlTransport implements Transport
{
    private ?\CurlHandle $handle = null;
    private ?int $pid = null;

    public function request(
        string $method,
        string $url,
        #[\SensitiveParameter]
        array $headers,
        int $timeoutSeconds,
    ): TransportResponse {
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

    private function handle(): ?\CurlHandle
    {
        $pid = getmypid();
        if ($this->handle !== null && ($pid === false || $this->pid !== $pid)) {
            $this->handle = null;
            $this->pid = null;
        }
        if ($this->handle === null) {
            $created = curl_init();
            if ($created === false) {
                return null;
            }
            $this->handle = $created;
            $this->pid = $pid === false ? null : $pid;
        }

        return $this->handle;
    }
}
