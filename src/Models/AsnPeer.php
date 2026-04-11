<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class AsnPeer
{
    public function __construct(
        public readonly string $asn,
        public readonly int $asnNumeric,
        public readonly string $organisation,
        public readonly string $registeredCountry,
        public readonly int $rank,
        public readonly string $rankText,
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
        );
    }
}
