<?php
/**
 * BigDataCloud — IP Geolocation Sample
 * Run: BIGDATACLOUD_API_KEY=your-key php samples/ip_geolocation.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\ConfidenceAreaHelper;

$client = BigDataCloudClient::fromEnvironment();

// 1. IP Geolocation
echo "=== IP Geolocation ===\n";
$geo = $client->ipGeolocation->get('1.1.1.1');
echo "IP:           {$geo->ip}\n";
echo "City:         {$geo->location->city}\n";
echo "Subdivision:  {$geo->location->principalSubdivision}\n";
echo "Country:      {$geo->country->name} ({$geo->country->isoAlpha2})\n";
echo "Organisation: {$geo->network->organisation}\n";
echo "BGP Prefix:   {$geo->network->bgpPrefix}\n";
echo "Last Updated: {$geo->lastUpdated}\n";

// 2. With Confidence Area
echo "\n=== IP Geolocation with Confidence Area ===\n";
$geoArea = $client->ipGeolocation->getWithConfidenceArea('1.1.1.1');
echo "City:         {$geoArea->location->city}, {$geoArea->country->name}\n";
echo "Confidence:   {$geoArea->confidence}\n";
$polygons = ConfidenceAreaHelper::splitIntoPolygons($geoArea->confidenceArea);
echo "Total points: " . count($geoArea->confidenceArea) . "\n";
echo "Polygons:     " . count($polygons) . "\n";
foreach ($polygons as $i => $ring) {
    echo "  Ring " . ($i + 1) . ": " . count($ring) . " points\n";
}

// 3. Full with Hazard Report
echo "\n=== Full Geolocation + Hazard Report ===\n";
$full = $client->ipGeolocation->getFull('185.220.101.1');
echo "IP:            {$full->ip}\n";
echo "City:          {$full->location->city}, {$full->country->name}\n";
echo "Threat:        {$full->securityThreat}\n";
echo "Is Tor:        " . ($full->hazardReport->isKnownAsTorServer ? 'true' : 'false') . "\n";
echo "Hosting Score: {$full->hazardReport->hostingLikelihood}/10\n";

// 4. Country by IP
echo "\n=== Country by IP ===\n";
$country = $client->ipGeolocation->getCountryByIp('8.8.8.8');
echo "Country:  {$country->name} ({$country->isoAlpha2})\n";
echo "Currency: {$country->currency->code} — {$country->currency->name}\n";
echo "Calling:  +{$country->callingCode}\n";

// 5. Country Info
echo "\n=== Country Info (AU) ===\n";
$info = $client->ipGeolocation->getCountryInfo('AU');
echo "Name:      {$info->name} ({$info->isoAlpha2})\n";
echo "Full name: {$info->isoNameFull}\n";
echo "Region:    {$info->unRegion}\n";
echo "WB Income: {$info->wbIncomeLevel->value}\n";
echo "Flag:      {$info->countryFlagEmoji}\n";

// 6. All Countries
echo "\n=== All Countries (first 3) ===\n";
$countries = $client->ipGeolocation->getAllCountries();
echo "Total: " . count($countries) . "\n";
foreach (array_slice($countries, 0, 3) as $c) {
    echo "  {$c->isoAlpha2} — {$c->name} ({$c->currency->code})\n";
}

// 7. Hazard Report
echo "\n=== Hazard Report ===\n";
$hazard = $client->ipGeolocation->getHazardReport('185.220.101.1');
echo "Is Tor:        " . ($hazard->isKnownAsTorServer ? 'true' : 'false') . "\n";
echo "Is VPN:        " . ($hazard->isKnownAsVpn ? 'true' : 'false') . "\n";
echo "Hosting Score: {$hazard->hostingLikelihood}/10\n";
echo "Spamhaus DROP: " . ($hazard->isSpamhausDrop ? 'true' : 'false') . "\n";

// 8. User Risk
echo "\n=== User Risk ===\n";
$risk = $client->ipGeolocation->getUserRisk('1.1.1.1');
echo "Risk:        {$risk->risk}\n";
echo "Description: {$risk->description}\n";

// 9. ASN Info (short)
echo "\n=== ASN Info (short) ===\n";
$asn = $client->ipGeolocation->getAsnInfo('AS13335');
echo "ASN:          {$asn->asn} ({$asn->asnNumeric})\n";
echo "Organisation: {$asn->organisation}\n";
echo "Registry:     {$asn->registry}\n";
echo "IPv4 Addrs:   " . number_format($asn->totalIpv4Addresses) . "\n";
echo "Rank:         {$asn->rankText}\n";

// 10. Network by IP
echo "\n=== Network by IP ===\n";
$net = $client->ipGeolocation->getNetworkByIp('8.8.8.8');
echo "BGP Prefix:   {$net->bgpPrefix}\n";
echo "Organisation: {$net->organisation}\n";
echo "Registry:     {$net->registry}\n";
echo "Country:      {$net->registeredCountryName}\n";
echo "Carriers:     " . count($net->carriers) . "\n";

// 11. Timezone by IANA ID
echo "\n=== Timezone by IANA ID ===\n";
$tz = $client->ipGeolocation->getTimezoneByIanaId('Australia/Adelaide');
echo "IANA ID:    {$tz->ianaTimeId}\n";
echo "Display:    {$tz->displayName}\n";
echo "UTC Offset: {$tz->utcOffset}\n";
echo "Local Time: {$tz->localTime}\n";

// 12. Timezone by IP
echo "\n=== Timezone by IP ===\n";
$tzIp = $client->ipGeolocation->getTimezoneByIp('203.10.76.1');
echo "IANA ID:    {$tzIp->ianaTimeId}\n";
echo "Offset:     {$tzIp->utcOffset}\n";
echo "Local Time: {$tzIp->localTime}\n";

// 13. User Agent
echo "\n=== User Agent ===\n";
$ua = $client->ipGeolocation->parseUserAgent(
    'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1'
);
echo "Device:  {$ua->device}\n";
echo "OS:      {$ua->os}\n";
echo "Browser: {$ua->userAgent}\n";
echo "Mobile:  " . ($ua->isMobile ? 'true' : 'false') . "\n";
echo "Spider:  " . ($ua->isSpider ? 'true' : 'false') . "\n";
