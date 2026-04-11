<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class ReverseGeocodeWithTimezoneResponse
{
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly string $plusCode,
        public readonly string $city,
        public readonly string $locality,
        public readonly string $postcode,
        public readonly string $principalSubdivision,
        public readonly string $principalSubdivisionCode,
        public readonly string $countryName,
        public readonly string $countryCode,
        public readonly string $continent,
        public readonly string $continentCode,
        public readonly bool $isEuropeanUnion,
        public readonly LocalityInfo $localityInfo,
        public readonly TimezoneResponse $timeZone,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            latitude: (float) ($data['latitude'] ?? 0),
            longitude: (float) ($data['longitude'] ?? 0),
            plusCode: (string) ($data['plusCode'] ?? ''),
            city: (string) ($data['city'] ?? ''),
            locality: (string) ($data['localityName'] ?? ''),
            postcode: (string) ($data['postcode'] ?? ''),
            principalSubdivision: (string) ($data['principalSubdivision'] ?? ''),
            principalSubdivisionCode: (string) ($data['principalSubdivisionCode'] ?? ''),
            countryName: (string) ($data['countryName'] ?? ''),
            countryCode: (string) ($data['countryCode'] ?? ''),
            continent: (string) ($data['continent'] ?? ''),
            continentCode: (string) ($data['continentCode'] ?? ''),
            isEuropeanUnion: (bool) ($data['isEuropeanUnion'] ?? false),
            localityInfo: LocalityInfo::fromArray($data['localityInfo'] ?? []),
            timeZone: TimezoneResponse::fromArray($data['timeZone'] ?? []),
        );
    }
}
