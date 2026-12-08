<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Query;
use BigDataCloud\Models\AsnInfo;
use BigDataCloud\Models\CountryByIpResponse;
use BigDataCloud\Models\CountryInfo;
use BigDataCloud\Models\HazardReport;
use BigDataCloud\Models\IpGeolocationFullResponse;
use BigDataCloud\Models\IpGeolocationResponse;
use BigDataCloud\Models\IpGeolocationWithConfidenceAreaResponse;
use BigDataCloud\Models\NetworkByIpResponse;
use BigDataCloud\Models\TimeZone;
use BigDataCloud\Models\UserAgentResponse;
use BigDataCloud\Models\UserRisk;

/** IP Geolocation package. Twelve public endpoints. */
class IpGeolocationApi
{
    public function __construct(private readonly HttpClient $http) {}

    /** Geolocation for an IP address. Omit $ip to geolocate the caller. */
    public function get(?string $ip = null, ?string $localityLanguage = null): IpGeolocationResponse
    {
        return IpGeolocationResponse::fromArray($this->http->get('/data/ip-geolocation', (new Query())
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Geolocation plus the confidence area. Omit $ip to geolocate the caller. */
    public function getWithConfidenceArea(?string $ip = null, ?string $localityLanguage = null): IpGeolocationWithConfidenceAreaResponse
    {
        return IpGeolocationWithConfidenceAreaResponse::fromArray($this->http->get('/data/ip-geolocation-with-confidence', (new Query())
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Geolocation, confidence area, and hazard report. Omit $ip to geolocate the caller. */
    public function getFull(?string $ip = null, ?string $localityLanguage = null): IpGeolocationFullResponse
    {
        return IpGeolocationFullResponse::fromArray($this->http->get('/data/ip-geolocation-full', (new Query())
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Country for an IP address, plus the top-level response fields. Omit $ip to use the caller. */
    public function getCountryByIp(?string $ip = null, ?string $localityLanguage = null): CountryByIpResponse
    {
        return CountryByIpResponse::fromArray($this->http->get('/data/country-by-ip', (new Query())
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Country record for an ISO code. The wire parameter is `code`. */
    public function getCountryInfo(string $countryCode, ?string $localityLanguage = null): CountryInfo
    {
        return CountryInfo::fromArray($this->http->get('/data/country-info', (new Query())
            ->requiredString('code', $countryCode)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Hazard report for an IP address. Omit $ip to report on the caller. */
    public function getHazardReport(?string $ip = null): HazardReport
    {
        return HazardReport::fromArray($this->http->get('/data/hazard-report', (new Query())
            ->optionalString('ip', $ip)
            ->all()));
    }

    /** Risk band for an IP address. Omit $ip to assess the caller. */
    public function getUserRisk(?string $ip = null): UserRisk
    {
        return UserRisk::fromArray($this->http->get('/data/user-risk', (new Query())
            ->optionalString('ip', $ip)
            ->all()));
    }

    /** Short ASN record. $asn accepts `AS14618`, `ASN14618`, or `14618`. */
    public function getAsnInfo(string $asn, ?string $localityLanguage = null): AsnInfo
    {
        return AsnInfo::fromArray($this->http->get('/data/asn-info', (new Query())
            ->requiredString('asn', $asn)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Network registration for an IP address. Omit $ip to use the caller. */
    public function getNetworkByIp(?string $ip = null, ?string $localityLanguage = null): NetworkByIpResponse
    {
        return NetworkByIpResponse::fromArray($this->http->get('/data/network-by-ip', (new Query())
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Time zone for an IP address. $utcReference is a Unix time used to resolve daylight saving. */
    public function getTimezoneByIp(?string $ip = null, ?int $utcReference = null): TimeZone
    {
        return TimeZone::fromArray($this->http->get('/data/timezone-by-ip', (new Query())
            ->optionalString('ip', $ip)
            ->optionalInt('utcReference', $utcReference)
            ->all()));
    }

    /** Time zone for an IANA id such as Australia/Sydney. The wire parameter is `timeZoneId`. */
    public function getTimezoneByIanaId(string $ianaTimeZoneId, ?int $utcReference = null): TimeZone
    {
        return TimeZone::fromArray($this->http->get('/data/timezone-info', (new Query())
            ->requiredString('timeZoneId', $ianaTimeZoneId)
            ->optionalInt('utcReference', $utcReference)
            ->all()));
    }

    /** Parse a user-agent string. The wire parameter is `userAgentRaw`. */
    public function parseUserAgent(string $userAgentString): UserAgentResponse
    {
        return UserAgentResponse::fromArray($this->http->get('/data/user-agent-info', (new Query())
            ->requiredString('userAgentRaw', $userAgentString)
            ->all()));
    }
}
