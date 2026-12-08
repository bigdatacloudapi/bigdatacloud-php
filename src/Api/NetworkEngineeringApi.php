<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Query;
use BigDataCloud\Models\AddressSpaceStatsIpv4Response;
use BigDataCloud\Models\AsnInfoFullResponse;
use BigDataCloud\Models\AsnRankListResponse;
use BigDataCloud\Models\AsnReceivingFromResponse;
use BigDataCloud\Models\AsnTransitToResponse;
use BigDataCloud\Models\NetworkByCidrResponse;
use BigDataCloud\Models\PrefixesListResponse;
use BigDataCloud\Models\TorExitNodesResponse;

/** Network Engineering package. Eight public endpoints. */
class NetworkEngineeringApi
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * Extended ASN record, including a capped peer sample.
     * $peersCap is omitted unless set. The server limit is 50.
     */
    public function getAsnInfoFull(string $asn, ?string $localityLanguage = null, ?int $peersCap = null): AsnInfoFullResponse
    {
        return AsnInfoFullResponse::fromArray($this->http->get('/data/asn-info-full', (new Query())
            ->requiredString('asn', $asn)
            ->optionalString('localityLanguage', $localityLanguage)
            ->optionalInt('peersCap', $peersCap, 0, 50)
            ->all()));
    }

    /**
     * One page of networks this ASN receives from.
     * batchSize defaults to 10 and offset to 0. batchSize cannot exceed 50.
     */
    public function getReceivingFrom(
        string $asn,
        int $batchSize = 10,
        int $offset = 0,
        ?string $localityLanguage = null,
    ): AsnReceivingFromResponse {
        return AsnReceivingFromResponse::fromArray($this->http->get('/data/asn-info-receiving-from', (new Query())
            ->requiredString('asn', $asn)
            ->defaultInt('batchSize', $batchSize, 1, 50)
            ->defaultInt('offset', $offset, 0, null)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /**
     * One page of networks this ASN provides transit to.
     * batchSize defaults to 10 and offset to 0. batchSize cannot exceed 50.
     */
    public function getTransitTo(
        string $asn,
        int $batchSize = 10,
        int $offset = 0,
        ?string $localityLanguage = null,
    ): AsnTransitToResponse {
        return AsnTransitToResponse::fromArray($this->http->get('/data/asn-info-transit-to', (new Query())
            ->requiredString('asn', $asn)
            ->defaultInt('batchSize', $batchSize, 1, 50)
            ->defaultInt('offset', $offset, 0, null)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /**
     * Ranked ASN list. Optional parameters are omitted unless the caller sets them.
     * batchSize cannot exceed 1000. sort and order use the documented wire names.
     */
    public function getAsnRankList(
        ?int $batchSize = null,
        ?int $offset = null,
        ?string $sort = null,
        ?string $order = null,
        ?string $localityLanguage = null,
    ): AsnRankListResponse {
        return AsnRankListResponse::fromArray($this->http->get('/data/asn-rank-list', (new Query())
            ->optionalInt('batchSize', $batchSize, 1, 1000)
            ->optionalInt('offset', $offset, 0, null)
            ->optionalString('sort', $sort)
            ->optionalString('order', $order)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /**
     * Active BGP prefixes. The wire name for $ipv4 is `isv4`.
     * Every argument is optional and is omitted unless set. batchSize cannot exceed 1000.
     */
    public function getBgpPrefixes(
        ?string $asn = null,
        ?bool $ipv4 = null,
        ?int $batchSize = null,
        ?int $offset = null,
        ?bool $bogonsOnly = null,
        ?string $sort = null,
        ?string $order = null,
        ?string $localityLanguage = null,
    ): PrefixesListResponse {
        return PrefixesListResponse::fromArray($this->http->get('/data/prefixes-list', (new Query())
            ->optionalString('asn', $asn)
            ->optionalBool('isv4', $ipv4)
            ->optionalInt('batchSize', $batchSize, 1, 1000)
            ->optionalInt('offset', $offset, 0, null)
            ->optionalBool('bogonsOnly', $bogonsOnly)
            ->optionalString('sort', $sort)
            ->optionalString('order', $order)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** IPv4 address-space statistics. The endpoint takes no parameters. */
    public function getAddressSpaceStatsIpv4(): AddressSpaceStatsIpv4Response
    {
        return AddressSpaceStatsIpv4Response::fromArray($this->http->get('/data/address-space-stats-ipv4', []));
    }

    /**
     * Networks inside a CIDR. depthLimit, subnetsBatchSize, and subnetsOffset are omitted unless set.
     * depthLimit must be at least 1. subnetsBatchSize cannot exceed 20.
     */
    public function getNetworksByCidr(
        string $cidr,
        ?string $localityLanguage = null,
        ?int $depthLimit = null,
        ?int $subnetsBatchSize = null,
        ?int $subnetsOffset = null,
    ): NetworkByCidrResponse {
        return NetworkByCidrResponse::fromArray($this->http->get('/data/network-by-cidr', (new Query())
            ->requiredString('cidr', $cidr)
            ->optionalString('localityLanguage', $localityLanguage)
            ->optionalInt('depthLimit', $depthLimit, 1, null)
            ->optionalInt('subnetsBatchSize', $subnetsBatchSize, 1, 20)
            ->optionalInt('subnetsOffset', $subnetsOffset, 0, null)
            ->all()));
    }

    /**
     * Geolocated Tor exit nodes. Optional parameters are omitted unless set.
     * batchSize cannot exceed 1000.
     */
    public function getTorExitNodes(
        ?int $batchSize = null,
        ?int $offset = null,
        ?string $sort = null,
        ?string $order = null,
        ?string $localityLanguage = null,
    ): TorExitNodesResponse {
        return TorExitNodesResponse::fromArray($this->http->get('/data/tor-exit-nodes-list', (new Query())
            ->optionalInt('batchSize', $batchSize, 1, 1000)
            ->optionalInt('offset', $offset, 0, null)
            ->optionalString('sort', $sort)
            ->optionalString('order', $order)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }
}
