<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class Location
{
    public function __construct(
        public readonly string $continent,
        public readonly string $continentCode,
        public readonly bool $isEuropeanUnion,
        public readonly string $city,
        public readonly string $locality,
        public readonly string $postcode,
        public readonly string $plusCode,
        public readonly string $principalSubdivision,
        public readonly string $principalSubdivisionCode,
        public readonly string $countryName,
        public readonly string $countryCode,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            continent: (string) ($data['continent'] ?? ''),
            continentCode: (string) ($data['continentCode'] ?? ''),
            isEuropeanUnion: (bool) ($data['isEuropeanUnion'] ?? false),
            city: (string) ($data['city'] ?? ''),
            locality: (string) ($data['localityName'] ?? ''),
            postcode: (string) ($data['postcode'] ?? ''),
            plusCode: (string) ($data['plusCode'] ?? ''),
            principalSubdivision: (string) ($data['principalSubdivision'] ?? ''),
            principalSubdivisionCode: (string) ($data['principalSubdivisionCode'] ?? ''),
            countryName: (string) ($data['countryName'] ?? ''),
            countryCode: (string) ($data['countryCode'] ?? ''),
        );
    }
}
