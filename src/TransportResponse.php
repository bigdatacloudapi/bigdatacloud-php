<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * One HTTP response, or a network failure when no status was received.
 */
final class TransportResponse
{
    public function __construct(
        public readonly int $status,
        public readonly string $body,
        public readonly ?string $networkError = null,
    ) {}

    public static function network(string $message): self
    {
        return new self(0, '', $message);
    }
}
