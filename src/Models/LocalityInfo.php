<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class LocalityInfo
{
    /** @param AdministrativeArea[] $administrative */
    /** @param AdministrativeArea[] $informative */
    public function __construct(
        public readonly array $administrative,
        public readonly array $informative,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            administrative: array_map(
                fn(array $a) => AdministrativeArea::fromArray($a),
                $data['administrative'] ?? []
            ),
            informative: array_map(
                fn(array $a) => AdministrativeArea::fromArray($a),
                $data['informative'] ?? []
            ),
        );
    }
}
