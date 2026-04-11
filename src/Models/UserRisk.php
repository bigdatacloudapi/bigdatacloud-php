<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class UserRisk
{
    public function __construct(
        public readonly string $risk,
        public readonly string $description,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            risk: (string) ($data['risk'] ?? ''),
            description: (string) ($data['description'] ?? ''),
        );
    }
}
