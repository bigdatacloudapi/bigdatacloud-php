<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$api = $client->reverseGeocoding;
$latitude = BigDataCloudClient::EXAMPLE_LATITUDE;
$longitude = BigDataCloudClient::EXAMPLE_LONGITUDE;

$place = $api->reverseGeocode($latitude, $longitude);
echo $place->city, ', ', $place->countryName, PHP_EOL;

$withZone = $api->reverseGeocodeWithTimezone($latitude, $longitude);
echo $withZone->timeZone?->ianaTimeId, PHP_EOL;

$zone = $api->getTimezoneByLocation($latitude, $longitude);
echo $zone->effectiveTimeZoneFull, PHP_EOL;
