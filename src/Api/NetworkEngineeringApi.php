<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Models\{
    AsnInfoFullResponse,
    AsnInfoResponse,
    PrefixesListResponse,
    AsnRankListResponse,
    TorExitNodesResponse,
    NetworkByIpResponse,
};

/** Network Engineering package — 7 endpoints. */
class NetworkEngineeringApi
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly string $apiKey,
    ) {}

    /** Returns extended ASN info including peers, transit, prefix counts, and service area. */
    public function getAsnInfoFull(string $asn, string $localityLanguage = 'en'): AsnInfoFullResponse
    {
        return AsnInfoFullResponse::fromArray($this->http->get('asn-info-full', $this->auth([
            'asn' => $asn, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns paginated upstream providers (ASNs this ASN receives traffic from). */
    public function getReceivingFrom(string $asn, int $batchSize = 25, int $offset = 0, string $localityLanguage = 'en'): AsnInfoFullResponse
    {
        return AsnInfoFullResponse::fromArray($this->http->get('asn-info-receiving-from', $this->auth([
            'asn' => $asn, 'batchSize' => $batchSize, 'offset' => $offset, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns paginated downstream peers (ASNs this ASN provides transit to). */
    public function getTransitTo(string $asn, int $batchSize = 25, int $offset = 0, string $localityLanguage = 'en'): AsnInfoFullResponse
    {
        return AsnInfoFullResponse::fromArray($this->http->get('asn-info-transit-to', $this->auth([
            'asn' => $asn, 'batchSize' => $batchSize, 'offset' => $offset, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns paginated active BGP prefixes for an ASN. Set $ipv4=false for IPv6. */
    public function getBgpPrefixes(string $asn, bool $ipv4 = true, int $batchSize = 25, int $offset = 0): PrefixesListResponse
    {
        return PrefixesListResponse::fromArray($this->http->get('prefixes-list', $this->auth([
            'asn' => $asn, 'isv4' => $ipv4 ? 'true' : 'false',
            'batchSize' => $batchSize, 'offset' => $offset,
        ])));
    }

    /** Returns all networks announced on BGP within a CIDR range. */
    public function getNetworksByCidr(string $cidr, string $localityLanguage = 'en'): array
    {
        return $this->http->get('network-by-cidr', $this->auth([
            'cidr' => $cidr, 'localityLanguage' => $localityLanguage,
        ]));
    }

    /** Returns a paginated ranked list of all ASNs by IPv4 address space. */
    public function getAsnRankList(int $batchSize = 15, int $offset = 0): AsnRankListResponse
    {
        return AsnRankListResponse::fromArray($this->http->get('asn-rank-list', $this->auth([
            'batchSize' => $batchSize, 'offset' => $offset,
        ])));
    }

    /** Returns a paginated list of active Tor exit nodes. */
    public function getTorExitNodes(int $batchSize = 25, int $offset = 0): TorExitNodesResponse
    {
        return TorExitNodesResponse::fromArray($this->http->get('tor-exit-nodes-list', $this->auth([
            'batchSize' => $batchSize, 'offset' => $offset,
        ])));
    }

    private function auth(array $params): array
    {
        return array_merge($params, ['key' => $this->apiKey]);
    }
}
