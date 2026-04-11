<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class PhoneValidationResponse
{
    public function __construct(
        public readonly bool $isValid,
        public readonly string $e164Format,
        public readonly string $internationalFormat,
        public readonly string $nationalFormat,
        public readonly string $lineType,
        public readonly string $location,
        public readonly CountryInfo $country,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isValid: (bool) ($data['isValid'] ?? false),
            e164Format: (string) ($data['e164Format'] ?? ''),
            internationalFormat: (string) ($data['internationalFormat'] ?? ''),
            nationalFormat: (string) ($data['nationalFormat'] ?? ''),
            lineType: (string) ($data['lineType'] ?? ''),
            location: (string) ($data['location'] ?? ''),
            country: CountryInfo::fromArray($data['country'] ?? []),
        );
    }
}
