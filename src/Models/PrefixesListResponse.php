<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class BgpPrefix
{
    public function __construct(
        public readonly string $bgpPrefix,
        public readonly string $bgpPrefixNetworkAddress,
        public readonly string $bgpPrefixLastAddress,
        public readonly int $totalAddresses,
        public readonly string $allocationDate,
        public readonly bool $isBogon,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            bgpPrefix: (string) ($data['bgpPrefix'] ?? ''),
            bgpPrefixNetworkAddress: (string) ($data['bgpPrefixNetworkAddress'] ?? ''),
            bgpPrefixLastAddress: (string) ($data['bgpPrefixLastAddress'] ?? ''),
            totalAddresses: (int) ($data['totalAddresses'] ?? 0),
            allocationDate: (string) ($data['allocationDate'] ?? ''),
            isBogon: (bool) ($data['isBogon'] ?? false),
        );
    }
}

class PrefixesListResponse
{
    /** @param BgpPrefix[] $prefixes */
    public function __construct(
        public readonly string $asn,
        public readonly int $total,
        public readonly array $prefixes,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            asn: (string) ($data['asn'] ?? ''),
            total: (int) ($data['total'] ?? 0),
            prefixes: array_map(fn(array $p) => BgpPrefix::fromArray($p), $data['prefixes'] ?? []),
        );
    }
}
