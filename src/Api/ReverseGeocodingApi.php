<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Models\{ReverseGeocodeResponse, ReverseGeocodeWithTimezoneResponse, TimezoneResponse};

/** Reverse Geocoding package — 3 endpoints. */
class ReverseGeocodingApi
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly string $apiKey,
    ) {}

    /** Converts GPS coordinates to city, locality, subdivision, and country. */
    public function reverseGeocode(float $latitude, float $longitude, string $localityLanguage = 'en'): ReverseGeocodeResponse
    {
        return ReverseGeocodeResponse::fromArray($this->http->get('reverse-geocode', $this->auth([
            'latitude' => $latitude, 'longitude' => $longitude, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Converts GPS coordinates to locality and timezone in a single call. */
    public function reverseGeocodeWithTimezone(float $latitude, float $longitude, string $localityLanguage = 'en'): ReverseGeocodeWithTimezoneResponse
    {
        return ReverseGeocodeWithTimezoneResponse::fromArray($this->http->get('reverse-geocode-with-timezone', $this->auth([
            'latitude' => $latitude, 'longitude' => $longitude, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns timezone information for GPS coordinates. */
    public function getTimezoneByLocation(float $latitude, float $longitude): TimezoneResponse
    {
        return TimezoneResponse::fromArray($this->http->get('timezone-by-location', $this->auth([
            'latitude' => $latitude, 'longitude' => $longitude,
        ])));
    }

    private function auth(array $params): array
    {
        return array_merge($params, ['key' => $this->apiKey]);
    }
}
