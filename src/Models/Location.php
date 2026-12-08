<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Location nested on an IP geolocation response.
 *
 * Generated from endpoints.json (ip-geolocation.location, ip-geolocation-full.location, ip-geolocation-with-confidence.location). Regenerate with scripts/gen_php_models.py.
 */
class Location extends JsonModel
{
    public function __construct(
        public readonly ?string $principalSubdivision = null,
        public readonly ?string $isoPrincipalSubdivision = null,
        public readonly ?string $isoPrincipalSubdivisionCode = null,
        public readonly ?string $continent = null,
        public readonly ?string $continentCode = null,
        public readonly ?string $city = null,
        public readonly ?string $localityName = null,
        public readonly ?string $postcode = null,
        public readonly ?float $latitude = null,
        public readonly ?float $longitude = null,
        public readonly ?string $plusCode = null,
        public readonly ?FipsCode $fips = null,
        public readonly ?string $csdCode = null,
        public readonly ?TimeZone $timeZone = null,
        public readonly ?LocalityInfo $localityInfo = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'principalSubdivision',
            'isoPrincipalSubdivision',
            'isoPrincipalSubdivisionCode',
            'continent',
            'continentCode',
            'city',
            'localityName',
            'postcode',
            'latitude',
            'longitude',
            'plusCode',
            'fips',
            'csdCode',
            'timeZone',
            'localityInfo',
        ]);

        return new static(
            principalSubdivision: self::asString($known['principalSubdivision']),
            isoPrincipalSubdivision: self::asString($known['isoPrincipalSubdivision']),
            isoPrincipalSubdivisionCode: self::asString($known['isoPrincipalSubdivisionCode']),
            continent: self::asString($known['continent']),
            continentCode: self::asString($known['continentCode']),
            city: self::asString($known['city']),
            localityName: self::asString($known['localityName']),
            postcode: self::asString($known['postcode']),
            latitude: self::asFloat($known['latitude']),
            longitude: self::asFloat($known['longitude']),
            plusCode: self::asString($known['plusCode']),
            fips: FipsCode::fromNullable(self::objectArray($known['fips'])),
            csdCode: self::asString($known['csdCode']),
            timeZone: TimeZone::fromNullable(self::objectArray($known['timeZone'])),
            localityInfo: LocalityInfo::fromNullable(self::objectArray($known['localityInfo'])),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
