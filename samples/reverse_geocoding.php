<?php
/**
 * BigDataCloud — Reverse Geocoding Sample
 * Run: BIGDATACLOUD_API_KEY=your-key php samples/reverse_geocoding.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();

// 1. Reverse Geocode
echo "=== Reverse Geocode ===\n";
$r = $client->reverseGeocoding->reverseGeocode(-33.8688, 151.2093);
echo "City:        {$r->city}\n";
echo "Locality:    {$r->locality}\n";
echo "Subdivision: {$r->principalSubdivision} ({$r->principalSubdivisionCode})\n";
echo "Country:     {$r->countryName} ({$r->countryCode})\n";
echo "Postcode:    {$r->postcode}\n";
echo "Plus Code:   {$r->plusCode}\n";
echo "Administrative hierarchy:\n";
foreach ($r->localityInfo->administrative as $area) {
    echo "  Level {$area->adminLevel}: {$area->name} ({$area->isoCode})\n";
}

// 2. With Timezone
echo "\n=== Reverse Geocode with Timezone ===\n";
$rt = $client->reverseGeocoding->reverseGeocodeWithTimezone(35.6762, 139.6503);
echo "City:       {$rt->city}\n";
echo "Country:    {$rt->countryName}\n";
echo "Timezone:   {$rt->timeZone->ianaTimeId}\n";
echo "UTC Offset: {$rt->timeZone->utcOffset}\n";
echo "DST:        " . ($rt->timeZone->isDaylightSavingTime ? 'true' : 'false') . "\n";
echo "Local Time: {$rt->timeZone->localTime}\n";

// 3. In Japanese
echo "\n=== Reverse Geocode in Japanese ===\n";
$ja = $client->reverseGeocoding->reverseGeocode(35.6762, 139.6503, 'ja');
echo "City:        {$ja->city}\n";
echo "Subdivision: {$ja->principalSubdivision}\n";
echo "Country:     {$ja->countryName}\n";

// 4. Timezone by Location
echo "\n=== Timezone by Location ===\n";
$tz = $client->reverseGeocoding->getTimezoneByLocation(-33.8688, 151.2093);
echo "IANA ID:    {$tz->ianaTimeId}\n";
echo "Display:    {$tz->displayName}\n";
echo "UTC Offset: {$tz->utcOffset}\n";
echo "Local Time: {$tz->localTime}\n";
