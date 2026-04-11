<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Models\{
    IpGeolocationResponse,
    IpGeolocationWithConfidenceAreaResponse,
    IpGeolocationFullResponse,
    CountryInfo,
    HazardReport,
    UserRisk,
    AsnInfoResponse,
    NetworkByIpResponse,
    TimezoneResponse,
    UserAgentResponse,
};

/** IP Geolocation package — 13 endpoints. */
class IpGeolocationApi
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly string $apiKey,
    ) {}

    /** Returns geolocation data for an IP address. Pass null to use the caller's IP. */
    public function get(?string $ip = null, string $localityLanguage = 'en'): IpGeolocationResponse
    {
        $p = ['localityLanguage' => $localityLanguage];
        if ($ip !== null) $p['ip'] = $ip;
        return IpGeolocationResponse::fromArray($this->http->get('ip-geolocation', $this->auth($p)));
    }

    /** Returns geolocation including confidence area polygon(s). */
    public function getWithConfidenceArea(?string $ip = null, string $localityLanguage = 'en'): IpGeolocationWithConfidenceAreaResponse
    {
        $p = ['localityLanguage' => $localityLanguage];
        if ($ip !== null) $p['ip'] = $ip;
        return IpGeolocationWithConfidenceAreaResponse::fromArray($this->http->get('ip-geolocation-with-confidence', $this->auth($p)));
    }

    /** Returns full geolocation including confidence area and hazard report. */
    public function getFull(?string $ip = null, string $localityLanguage = 'en'): IpGeolocationFullResponse
    {
        $p = ['localityLanguage' => $localityLanguage];
        if ($ip !== null) $p['ip'] = $ip;
        return IpGeolocationFullResponse::fromArray($this->http->get('ip-geolocation-full', $this->auth($p)));
    }

    /** Returns country information for an IP address. */
    public function getCountryByIp(?string $ip = null, string $localityLanguage = 'en'): CountryInfo
    {
        $p = ['localityLanguage' => $localityLanguage];
        if ($ip !== null) $p['ip'] = $ip;
        $data = $this->http->get('country-by-ip', $this->auth($p));
        return CountryInfo::fromArray($data['country'] ?? $data);
    }

    /** Returns detailed information about a country by ISO code. */
    public function getCountryInfo(string $countryCode, string $localityLanguage = 'en'): CountryInfo
    {
        return CountryInfo::fromArray($this->http->get('country-info', $this->auth([
            'code' => $countryCode, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /**
     * Returns a list of all countries with full details.
     * @return CountryInfo[]
     */
    public function getAllCountries(string $localityLanguage = 'en'): array
    {
        $data = $this->http->get('countries', $this->auth(['localityLanguage' => $localityLanguage]));
        return array_map(fn(array $c) => CountryInfo::fromArray($c), $data);
    }

    /** Returns a detailed hazard and threat report for an IP address. */
    public function getHazardReport(?string $ip = null): HazardReport
    {
        $p = [];
        if ($ip !== null) $p['ip'] = $ip;
        return HazardReport::fromArray($this->http->get('hazard-report', $this->auth($p)));
    }

    /** Returns a risk assessment suitable for e-commerce and sign-up flows. */
    public function getUserRisk(?string $ip = null): UserRisk
    {
        $p = [];
        if ($ip !== null) $p['ip'] = $ip;
        return UserRisk::fromArray($this->http->get('user-risk', $this->auth($p)));
    }

    /** Returns short ASN information (no peers/transit lists). */
    public function getAsnInfo(string $asn, string $localityLanguage = 'en'): AsnInfoResponse
    {
        return AsnInfoResponse::fromArray($this->http->get('asn-info', $this->auth([
            'asn' => $asn, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns detailed network information for an IP address. */
    public function getNetworkByIp(string $ip, string $localityLanguage = 'en'): NetworkByIpResponse
    {
        return NetworkByIpResponse::fromArray($this->http->get('network-by-ip', $this->auth([
            'ip' => $ip, 'localityLanguage' => $localityLanguage,
        ])));
    }

    /** Returns timezone information for an IANA timezone ID (e.g. 'Australia/Sydney'). */
    public function getTimezoneByIanaId(string $ianaTimeZoneId): TimezoneResponse
    {
        return TimezoneResponse::fromArray($this->http->get('timezone-info', $this->auth([
            'timeZoneId' => $ianaTimeZoneId,
        ])));
    }

    /** Returns timezone information for an IP address. */
    public function getTimezoneByIp(?string $ip = null): TimezoneResponse
    {
        $p = [];
        if ($ip !== null) $p['ip'] = $ip;
        return TimezoneResponse::fromArray($this->http->get('timezone-by-ip', $this->auth($p)));
    }

    /** Parses a User-Agent string into device, OS and browser info. */
    public function parseUserAgent(string $userAgentString): UserAgentResponse
    {
        if (trim($userAgentString) === '') {
            throw new \InvalidArgumentException('userAgentString must not be empty.');
        }
        return UserAgentResponse::fromArray($this->http->get('user-agent-info', $this->auth([
            'userAgentRaw' => $userAgentString,
        ])));
    }

    private function auth(array $params): array
    {
        return array_merge($params, ['key' => $this->apiKey]);
    }
}
