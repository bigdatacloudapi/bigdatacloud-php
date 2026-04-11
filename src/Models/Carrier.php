<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class Carrier
{
    public function __construct(
        public readonly string $asn,
        public readonly int $asnNumeric,
        public readonly string $organisation,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            asn: (string) ($data['asn'] ?? ''),
            asnNumeric: (int) ($data['asnNumeric'] ?? 0),
            organisation: (string) ($data['organisation'] ?? ''),
        );
    }
}
