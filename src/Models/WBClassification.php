<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/** A World Bank region or income level classification. */
class WBClassification
{
    public function __construct(
        public readonly string $id,
        public readonly string $value,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            value: (string) ($data['value'] ?? ''),
        );
    }
}
