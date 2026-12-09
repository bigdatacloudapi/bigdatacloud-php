<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Query;
use BigDataCloud\Models\ReverseGeocodeResponse;
use BigDataCloud\Models\ReverseGeocodeWithTimezoneResponse;
use BigDataCloud\Models\TimeZone;

/** Reverse geocoding package. Three public endpoints. */
class ReverseGeocodingApi
{
    public function __construct(private readonly HttpClient $http) {}

    /** City, locality, subdivision, and country for a coordinate pair. */
    public function reverseGeocode(
        float $latitude,
        float $longitude,
        ?string $localityLanguage = null,
    ): ReverseGeocodeResponse {
        return ReverseGeocodeResponse::fromArray($this->http->get('/data/reverse-geocode', (new Query())
            ->coordinates($latitude, $longitude)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Locality and time zone for a coordinate pair. */
    public function reverseGeocodeWithTimezone(
        float $latitude,
        float $longitude,
        ?string $localityLanguage = null,
    ): ReverseGeocodeWithTimezoneResponse {
        return ReverseGeocodeWithTimezoneResponse::fromArray($this->http->get('/data/reverse-geocode-with-timezone', (new Query())
            ->coordinates($latitude, $longitude)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Time zone for a coordinate pair. $utcReference is a Unix time used to resolve daylight saving. */
    public function getTimezoneByLocation(
        float $latitude,
        float $longitude,
        ?int $utcReference = null,
    ): TimeZone {
        return TimeZone::fromArray($this->http->get('/data/timezone-by-location', (new Query())
            ->coordinates($latitude, $longitude)
            ->optionalInt('utcReference', $utcReference)
            ->all()));
    }
}
