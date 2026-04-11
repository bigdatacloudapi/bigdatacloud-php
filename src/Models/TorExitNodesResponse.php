<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class TorExitNode
{
    public function __construct(
        public readonly string $ip,
        public readonly string $countryCode,
        public readonly string $countryName,
        public readonly string $asn,
        public readonly string $organisation,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ip: (string) ($data['ip'] ?? ''),
            countryCode: (string) ($data['countryCode'] ?? ''),
            countryName: (string) ($data['countryName'] ?? ''),
            asn: (string) ($data['asn'] ?? ''),
            organisation: (string) ($data['organisation'] ?? ''),
        );
    }
}

class TorExitNodesResponse
{
    /** @param TorExitNode[] $nodes */
    public function __construct(
        public readonly int $total,
        public readonly array $nodes,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            total: (int) ($data['total'] ?? 0),
            nodes: array_map(fn(array $n) => TorExitNode::fromArray($n), $data['nodes'] ?? []),
        );
    }
}
