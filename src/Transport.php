<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * HTTP transport used by {@see HttpClient}. Tests supply their own implementation.
 */
interface Transport
{
    /**
     * @param list<string> $headers Header lines such as "Accept: application/json".
     */
    public function request(
        string $method,
        string $url,
        #[\SensitiveParameter]
        array $headers,
        int $timeoutSeconds,
    ): TransportResponse;
}
