<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/** A latitude/longitude coordinate, used in confidence area polygons. */
class GeoPoint
{
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            latitude: (float) ($data['latitude'] ?? 0),
            longitude: (float) ($data['longitude'] ?? 0),
        );
    }
}
