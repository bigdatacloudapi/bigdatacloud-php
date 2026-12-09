<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One latitude and longitude pair. Used for confidence-area rings.
 *
 * Generated from endpoints.json (ip-geolocation-full.confidenceArea[], ip-geolocation-with-confidence.confidenceArea[], asn-info-full.confidenceArea[]). Regenerate with scripts/gen_php_models.py.
 */
class GeoPoint extends JsonModel
{
    public function __construct(
        public readonly ?float $latitude = null,
        public readonly ?float $longitude = null,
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
        ]);

        return new static(
            latitude: self::asFloat($known['latitude']),
            longitude: self::asFloat($known['longitude']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
