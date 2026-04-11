<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class AdministrativeArea
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $isoName,
        public readonly string $isoCode,
        public readonly int $adminLevel,
        public readonly int $order,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            isoName: (string) ($data['isoName'] ?? ''),
            isoCode: (string) ($data['isoCode'] ?? ''),
            adminLevel: (int) ($data['adminLevel'] ?? 0),
            order: (int) ($data['order'] ?? 0),
        );
    }
}
