<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class Currency
{
    public function __construct(
        public readonly int $numericCode,
        public readonly string $code,
        public readonly string $name,
        public readonly string $isoName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            numericCode: (int) ($data['numericCode'] ?? 0),
            code: (string) ($data['code'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            isoName: (string) ($data['isoName'] ?? ''),
        );
    }
}
