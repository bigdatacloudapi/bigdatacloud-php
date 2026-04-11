<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class AsnRankEntry
{
    public function __construct(
        public readonly string $asn,
        public readonly int $asnNumeric,
        public readonly string $organisation,
        public readonly string $registeredCountry,
        public readonly int $rank,
        public readonly string $rankText,
        public readonly int $totalIpv4Addresses,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            asn: (string) ($data['asn'] ?? ''),
            asnNumeric: (int) ($data['asnNumeric'] ?? 0),
            organisation: (string) ($data['organisation'] ?? ''),
            registeredCountry: (string) ($data['registeredCountry'] ?? ''),
            rank: (int) ($data['rank'] ?? 0),
            rankText: (string) ($data['rankText'] ?? ''),
            totalIpv4Addresses: (int) ($data['totalIpv4Addresses'] ?? 0),
        );
    }
}

class AsnRankListResponse
{
    /** @param AsnRankEntry[] $asns */
    public function __construct(
        public readonly int $total,
        public readonly array $asns,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            total: (int) ($data['total'] ?? 0),
            asns: array_map(fn(array $a) => AsnRankEntry::fromArray($a), $data['asns'] ?? []),
        );
    }
}
