<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class AsnInfoFullResponse
{
    /** @param AsnPeer[] $receivingFrom @param AsnPeer[] $transitTo @param GeoPoint[] $confidenceArea */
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
        public readonly int $totalReceivingFrom,
        public readonly int $totalTransitTo,
        public readonly array $receivingFrom,
        public readonly array $transitTo,
        public readonly array $confidenceArea,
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
            totalReceivingFrom: (int) ($data['totalReceivingFrom'] ?? 0),
            totalTransitTo: (int) ($data['totalTransitTo'] ?? 0),
            receivingFrom: array_map(fn(array $p) => AsnPeer::fromArray($p), $data['receivingFrom'] ?? []),
            transitTo: array_map(fn(array $p) => AsnPeer::fromArray($p), $data['transitTo'] ?? []),
            confidenceArea: array_map(fn(array $p) => GeoPoint::fromArray($p), $data['confidenceArea'] ?? []),
        );
    }
}
