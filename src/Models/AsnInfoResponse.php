<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class AsnInfoResponse
{
    public function __construct(
        public readonly string $asn,
        public readonly int $asnNumeric,
        public readonly string $organisation,
        public readonly string $name,
        public readonly string $registry,
        public readonly string $registeredCountry,
        public readonly int $rank,
        public readonly string $rankText,
        public readonly int $totalIpv4Addresses,
        public readonly int $totalIpv4Prefixes,
        public readonly int $totalIpv6Prefixes,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            asn: (string) ($data['asn'] ?? ''),
            asnNumeric: (int) ($data['asnNumeric'] ?? 0),
            organisation: (string) ($data['organisation'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            registry: (string) ($data['registry'] ?? ''),
            registeredCountry: (string) ($data['registeredCountry'] ?? ''),
            rank: (int) ($data['rank'] ?? 0),
            rankText: (string) ($data['rankText'] ?? ''),
            totalIpv4Addresses: (int) ($data['totalIpv4Addresses'] ?? 0),
            totalIpv4Prefixes: (int) ($data['totalIpv4Prefixes'] ?? 0),
            totalIpv6Prefixes: (int) ($data['totalIpv6Prefixes'] ?? 0),
        );
    }
}
