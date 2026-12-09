<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$ip = BigDataCloudClient::EXAMPLE_IP;
$api = $client->ipGeolocation;

$geo = $api->get($ip);
echo $geo->country?->name, ' ', $geo->location?->city, PHP_EOL;

$withArea = $api->getWithConfidenceArea($ip);
echo 'confidence ', $withArea->confidence, PHP_EOL;

$full = $api->getFull($ip);
echo 'anycast ', json_encode($full->hazardReport?->isAnycast), PHP_EOL;

$countryByIp = $api->getCountryByIp($ip);
echo $countryByIp->country?->isoAlpha2, PHP_EOL;

$country = $api->getCountryInfo('AU');
echo $country->name, PHP_EOL;

$hazard = $api->getHazardReport($ip);
echo 'tor ', json_encode($hazard->isKnownAsTorServer), PHP_EOL;

$risk = $api->getUserRisk($ip);
echo $risk->risk, PHP_EOL;

$asn = $api->getAsnInfo(BigDataCloudClient::EXAMPLE_ASN);
echo $asn->organisation, PHP_EOL;

$network = $api->getNetworkByIp($ip);
echo $network->bgpPrefix, PHP_EOL;

$zone = $api->getTimezoneByIp($ip);
echo $zone->ianaTimeId, PHP_EOL;

$byId = $api->getTimezoneByIanaId(BigDataCloudClient::EXAMPLE_TIME_ZONE);
echo $byId->displayName, PHP_EOL;

$agent = $api->parseUserAgent('ExampleBrowser/1.0');
echo $agent->userAgentDisplay, PHP_EOL;
