<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for reverse-geocode-with-timezone.
 *
 * Generated from endpoints.json (ROOT:reverse-geocode-with-timezone). Regenerate with scripts/gen_php_models.py.
 */
class ReverseGeocodeWithTimezoneResponse extends JsonModel
{
    public function __construct(
        public readonly ?float $latitude = null,
        public readonly ?float $longitude = null,
        public readonly ?string $localityLanguageRequested = null,
        public readonly ?string $continent = null,
        public readonly ?string $continentCode = null,
        public readonly ?string $countryName = null,
        public readonly ?string $countryCode = null,
        public readonly ?string $principalSubdivision = null,
        public readonly ?string $principalSubdivisionCode = null,
        public readonly ?string $city = null,
        public readonly ?string $locality = null,
        public readonly ?string $postcode = null,
        public readonly ?string $plusCode = null,
        public readonly ?FipsCode $fips = null,
        public readonly ?string $csdCode = null,
        public readonly ?LocalityInfo $localityInfo = null,
        public readonly ?TimeZone $timeZone = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'latitude',
            'longitude',
            'localityLanguageRequested',
            'continent',
            'continentCode',
            'countryName',
            'countryCode',
            'principalSubdivision',
            'principalSubdivisionCode',
            'city',
            'locality',
            'postcode',
            'plusCode',
            'fips',
            'csdCode',
            'localityInfo',
            'timeZone',
        ]);

        return new static(
            latitude: self::asFloat($known['latitude']),
            longitude: self::asFloat($known['longitude']),
            localityLanguageRequested: self::asString($known['localityLanguageRequested']),
            continent: self::asString($known['continent']),
            continentCode: self::asString($known['continentCode']),
            countryName: self::asString($known['countryName']),
            countryCode: self::asString($known['countryCode']),
            principalSubdivision: self::asString($known['principalSubdivision']),
            principalSubdivisionCode: self::asString($known['principalSubdivisionCode']),
            city: self::asString($known['city']),
            locality: self::asString($known['locality']),
            postcode: self::asString($known['postcode']),
            plusCode: self::asString($known['plusCode']),
            fips: FipsCode::fromNullable(self::objectArray($known['fips'])),
            csdCode: self::asString($known['csdCode']),
            localityInfo: LocalityInfo::fromNullable(self::objectArray($known['localityInfo'])),
            timeZone: TimeZone::fromNullable(self::objectArray($known['timeZone'])),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
