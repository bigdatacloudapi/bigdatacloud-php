<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\Transport;
use BigDataCloud\TransportResponse;

/** Queues scripted responses and records every request. */
final class ArrayTransport implements Transport
{
    /** @var list<TransportResponse> */
    private array $queued;

    /** @var list<array{method: string, url: string, headers: list<string>, timeout: int}> */
    public array $requests = [];

    /** @param list<TransportResponse> $queued */
    public function __construct(array $queued = [])
    {
        $this->queued = $queued;
    }

    public function request(
        string $method,
        string $url,
        #[\SensitiveParameter]
        array $headers,
        int $timeoutSeconds,
    ): TransportResponse
    {
        $this->requests[] = [
            'method' => $method,
            'url' => $url,
            'headers' => array_values($headers),
            'timeout' => $timeoutSeconds,
        ];
        if ($this->queued === []) {
            return new TransportResponse(500, '{"status":500,"description":"no queued response"}');
        }

        return array_shift($this->queued);
    }
}
