<?php
/**
 * BigDataCloud — Network Engineering Sample
 * Run: BIGDATACLOUD_API_KEY=your-key php samples/network_engineering.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();

// 1. ASN Info Full
echo "=== ASN Info Extended (AS13335) ===\n";
$asn = $client->networkEngineering->getAsnInfoFull('AS13335');
echo "ASN:              {$asn->asn}\n";
echo "Organisation:     {$asn->organisation}\n";
echo "Total Receiving:  {$asn->totalReceivingFrom}\n";
echo "Total Transit To: {$asn->totalTransitTo}\n";
echo "IPv4 Addresses:   " . number_format($asn->totalIpv4Addresses) . "\n";
echo "Rank:             {$asn->rankText}\n";
echo "Upstream providers (top 3):\n";
foreach (array_slice($asn->receivingFrom, 0, 3) as $peer) {
    echo "  {$peer->asn} — {$peer->organisation} ({$peer->registeredCountry})\n";
}

// 2. Receiving From (paginated)
echo "\n=== ASN Receiving From (page 1) ===\n";
$rf = $client->networkEngineering->getReceivingFrom('AS13335', 5);
echo "Total: {$rf->totalReceivingFrom}\n";
foreach ($rf->receivingFrom as $peer) {
    echo "  {$peer->asn} — {$peer->organisation}\n";
}

// 3. Transit To
echo "\n=== ASN Transit To (page 1) ===\n";
$tt = $client->networkEngineering->getTransitTo('AS13335', 5);
echo "Total: {$tt->totalTransitTo}\n";
foreach ($tt->transitTo as $peer) {
    echo "  {$peer->asn} — {$peer->organisation}\n";
}

// 4. BGP Prefixes
echo "\n=== BGP Prefixes (AS13335, first 5) ===\n";
$prefixes = $client->networkEngineering->getBgpPrefixes('AS13335', true, 5);
echo "Total: {$prefixes->total}\n";
foreach ($prefixes->prefixes as $p) {
    echo "  {$p->bgpPrefix}  {$p->bgpPrefixNetworkAddress} — {$p->bgpPrefixLastAddress}\n";
}

// 5. Networks by CIDR
echo "\n=== Networks by CIDR ===\n";
$net = $client->networkEngineering->getNetworksByCidr('1.1.1.0/24');
echo "CIDR:         " . ($net['cidr'] ?? '') . "\n";
echo "Parent:       " . ($net['parent'] ?? '') . "\n";
echo "Organisation: " . ($net['network']['organisation'] ?? '') . "\n";
echo "Registry:     " . ($net['network']['registry'] ?? '') . "\n";
echo "Country:      " . ($net['network']['registeredCountryName'] ?? '') . "\n";

// 6. ASN Rank List
echo "\n=== Top 5 ASNs by IPv4 Space ===\n";
$ranks = $client->networkEngineering->getAsnRankList(5);
echo "Total ASNs: " . number_format($ranks->total) . "\n";
foreach ($ranks->asns as $a) {
    echo "  #{$a->rank} {$a->asn} — {$a->organisation} ({$a->registeredCountry}) — " . number_format($a->totalIpv4Addresses) . " IPs\n";
}

// 7. Tor Exit Nodes
echo "\n=== Tor Exit Nodes (first 5) ===\n";
$tor = $client->networkEngineering->getTorExitNodes(5);
echo "Total active nodes: {$tor->total}\n";
foreach ($tor->nodes as $node) {
    echo "  {$node->ip} — {$node->countryName} ({$node->countryCode})\n";
}
