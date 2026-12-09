<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * FIPS codes nested on a location.
 *
 * Generated from endpoints.json (ip-geolocation.location.fips, ip-geolocation-full.location.fips, ip-geolocation-with-confidence.location.fips). Regenerate with scripts/gen_php_models.py.
 */
class FipsCode extends JsonModel
{
    public function __construct(
        public readonly ?string $state = null,
        public readonly ?string $county = null,
        public readonly ?string $countySubdivision = null,
        public readonly ?string $place = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'state',
            'county',
            'countySubdivision',
            'place',
        ]);

        return new static(
            state: self::asString($known['state']),
            county: self::asString($known['county']),
            countySubdivision: self::asString($known['countySubdivision']),
            place: self::asString($known['place']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
