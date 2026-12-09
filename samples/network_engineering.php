<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$api = $client->networkEngineering;
$asn = BigDataCloudClient::EXAMPLE_ASN;

$full = $api->getAsnInfoFull($asn);
echo $full->organisation, PHP_EOL;

$receiving = $api->getReceivingFrom($asn);
echo $receiving->totalReceivingFrom, PHP_EOL;

$transit = $api->getTransitTo($asn);
echo $transit->totalTransitTo, PHP_EOL;

$ranks = $api->getAsnRankList(10, 0);
echo $ranks->total, PHP_EOL;

$prefixes = $api->getBgpPrefixes($asn);
echo $prefixes->total, PHP_EOL;

$space = $api->getAddressSpaceStatsIpv4();
echo $space->totalAddresses, PHP_EOL;

$networks = $api->getNetworksByCidr(BigDataCloudClient::EXAMPLE_CIDR);
echo $networks->cidr, PHP_EOL;

$tor = $api->getTorExitNodes(10, 0);
echo $tor->total, PHP_EOL;
