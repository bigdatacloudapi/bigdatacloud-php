<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\HttpClient;
use BigDataCloud\Models\JsonModel;
use BigDataCloud\TransportResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EndpointsTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string, 3: array<string, string>, 4: string, 5: array<string, string>}>
     */
    public static function endpoints(): array
    {
        $ip = BigDataCloudClient::EXAMPLE_IP;
        $asn = BigDataCloudClient::EXAMPLE_ASN;
        $lat = HttpClient::encodeValue(BigDataCloudClient::EXAMPLE_LATITUDE);
        $lon = HttpClient::encodeValue(BigDataCloudClient::EXAMPLE_LONGITUDE);
        $cidr = BigDataCloudClient::EXAMPLE_CIDR;
        $phone = BigDataCloudClient::EXAMPLE_PHONE;
        $email = BigDataCloudClient::EXAMPLE_EMAIL;
        $zone = BigDataCloudClient::EXAMPLE_TIME_ZONE;

        return [
            'ip-geolocation' => ['ip-geolocation', '/data/ip-geolocation', 'geo-full', ['ip' => $ip, 'localityLanguage' => 'fr'], 'geo-min', []],
            'ip-geolocation-with-confidence' => ['ip-geolocation-with-confidence', '/data/ip-geolocation-with-confidence', 'confidence-full', ['ip' => $ip, 'localityLanguage' => 'fr'], 'confidence-min', []],
            'ip-geolocation-full' => ['ip-geolocation-full', '/data/ip-geolocation-full', 'full-full', ['ip' => $ip, 'localityLanguage' => 'fr'], 'full-min', []],
            'country-by-ip' => ['country-by-ip', '/data/country-by-ip', 'country-ip-full', ['ip' => $ip, 'localityLanguage' => 'fr'], 'country-ip-min', []],
            'country-info' => ['country-info', '/data/country-info', 'country-full', ['code' => 'AU', 'localityLanguage' => 'fr'], 'country-min', ['code' => 'AU']],
            'hazard-report' => ['hazard-report', '/data/hazard-report', 'hazard-full', ['ip' => $ip], 'hazard-min', []],
            'user-risk' => ['user-risk', '/data/user-risk', 'risk-full', ['ip' => $ip], 'risk-min', []],
            'asn-info' => ['asn-info', '/data/asn-info', 'asn-full', ['asn' => $asn, 'localityLanguage' => 'fr'], 'asn-min', ['asn' => $asn]],
            'network-by-ip' => ['network-by-ip', '/data/network-by-ip', 'net-ip-full', ['ip' => $ip, 'localityLanguage' => 'fr'], 'net-ip-min', []],
            'timezone-by-ip' => ['timezone-by-ip', '/data/timezone-by-ip', 'tz-ip-full', ['ip' => $ip, 'utcReference' => '60'], 'tz-ip-min', []],
            'timezone-info' => ['timezone-info', '/data/timezone-info', 'tz-id-full', ['timeZoneId' => $zone, 'utcReference' => '60'], 'tz-id-min', ['timeZoneId' => $zone]],
            'user-agent-info' => ['user-agent-info', '/data/user-agent-info', 'ua', ['userAgentRaw' => 'ExampleBrowser/1.0'], 'ua', ['userAgentRaw' => 'ExampleBrowser/1.0']],
            'asn-info-full' => ['asn-info-full', '/data/asn-info-full', 'asn-ext-full', ['asn' => $asn, 'localityLanguage' => 'fr', 'peersCap' => '5'], 'asn-ext-min', ['asn' => $asn]],
            'asn-info-receiving-from' => ['asn-info-receiving-from', '/data/asn-info-receiving-from', 'recv-full', ['asn' => $asn, 'batchSize' => '12', 'offset' => '4', 'localityLanguage' => 'fr'], 'recv-min', ['asn' => $asn, 'batchSize' => '10', 'offset' => '0']],
            'asn-info-transit-to' => ['asn-info-transit-to', '/data/asn-info-transit-to', 'transit-full', ['asn' => $asn, 'batchSize' => '12', 'offset' => '4', 'localityLanguage' => 'fr'], 'transit-min', ['asn' => $asn, 'batchSize' => '10', 'offset' => '0']],
            'asn-rank-list' => ['asn-rank-list', '/data/asn-rank-list', 'rank-full', ['batchSize' => '15', 'offset' => '3', 'sort' => 'asn', 'order' => 'desc', 'localityLanguage' => 'fr'], 'rank-min', []],
            'prefixes-list' => ['prefixes-list', '/data/prefixes-list', 'prefix-full', ['asn' => $asn, 'isv4' => 'false', 'batchSize' => '15', 'offset' => '3', 'bogonsOnly' => 'true', 'sort' => 'bgpPrefix', 'order' => 'desc', 'localityLanguage' => 'fr'], 'prefix-min', []],
            'address-space-stats-ipv4' => ['address-space-stats-ipv4', '/data/address-space-stats-ipv4', 'space', [], 'space', []],
            'network-by-cidr' => ['network-by-cidr', '/data/network-by-cidr', 'cidr-full', ['cidr' => $cidr, 'localityLanguage' => 'fr', 'depthLimit' => '2', 'subnetsBatchSize' => '5', 'subnetsOffset' => '1'], 'cidr-min', ['cidr' => $cidr]],
            'tor-exit-nodes-list' => ['tor-exit-nodes-list', '/data/tor-exit-nodes-list', 'tor-full', ['batchSize' => '15', 'offset' => '3', 'sort' => 'countryCode', 'order' => 'desc', 'localityLanguage' => 'fr'], 'tor-min', []],
            'email-verify' => ['email-verify', '/data/email-verify', 'email', ['emailAddress' => $email], 'email', ['emailAddress' => $email]],
            'phone-number-validate' => ['phone-number-validate', '/data/phone-number-validate', 'phone-full', ['number' => $phone, 'countryCode' => BigDataCloudClient::EXAMPLE_COUNTRY_CODE, 'localityLanguage' => 'fr'], 'phone-min', ['number' => $phone, 'countryCode' => BigDataCloudClient::EXAMPLE_COUNTRY_CODE]],
            'phone-number-validate-by-ip' => ['phone-number-validate-by-ip', '/data/phone-number-validate-by-ip', 'phone-ip-full', ['number' => $phone, 'ip' => $ip, 'localityLanguage' => 'fr'], 'phone-ip-min', ['number' => $phone]],
            'reverse-geocode' => ['reverse-geocode', '/data/reverse-geocode', 'rev-full', ['latitude' => $lat, 'longitude' => $lon, 'localityLanguage' => 'fr'], 'rev-min', ['latitude' => $lat, 'longitude' => $lon]],
            'reverse-geocode-with-timezone' => ['reverse-geocode-with-timezone', '/data/reverse-geocode-with-timezone', 'rev-tz-full', ['latitude' => $lat, 'longitude' => $lon, 'localityLanguage' => 'fr'], 'rev-tz-min', ['latitude' => $lat, 'longitude' => $lon]],
            'timezone-by-location' => ['timezone-by-location', '/data/timezone-by-location', 'tz-loc-full', ['latitude' => $lat, 'longitude' => $lon, 'utcReference' => '60'], 'tz-loc-min', ['latitude' => $lat, 'longitude' => $lon]],
        ];
    }

    /**
     * @param array<string, string> $fullQuery
     * @param array<string, string> $minQuery
     */
    #[DataProvider('endpoints')]
    public function testEndpoint(string $id, string $path, string $full, array $fullQuery, string $min, array $minQuery): void
    {
        $fixture = json_decode((string) file_get_contents(__DIR__ . '/fixtures/' . $id . '.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($fixture);
        $body = json_encode($fixture, JSON_THROW_ON_ERROR);
        $transport = new ArrayTransport([
            new TransportResponse(200, $body),
            new TransportResponse(200, $body),
        ]);
        $client = $this->client($transport);

        $model = $this->dispatch($client, $full);
        $this->assertRequest($transport->requests[0], $path, $fullQuery);
        $this->assertMatches($model, $fixture);
        self::assertSame('kept-by-passthrough', $model->extra['zzUnknownFutureField'] ?? null);
        self::assertSame('kept-by-passthrough', $model->getRaw()['zzUnknownFutureField'] ?? null);

        $this->dispatch($client, $min);
        $this->assertRequest($transport->requests[1], $path, $minQuery);
    }

    private function client(ArrayTransport $transport): BigDataCloudClient
    {
        return new BigDataCloudClient('test-key', 9, 'http://127.0.0.1', 0, $transport, static function (int $microseconds): void {
        });
    }

    private function dispatch(BigDataCloudClient $client, string $name): JsonModel
    {
        $ip = BigDataCloudClient::EXAMPLE_IP;
        $asn = BigDataCloudClient::EXAMPLE_ASN;
        $lat = BigDataCloudClient::EXAMPLE_LATITUDE;
        $lon = BigDataCloudClient::EXAMPLE_LONGITUDE;

        return match ($name) {
            'geo-full' => $client->ipGeolocation->get($ip, 'fr'),
            'geo-min' => $client->ipGeolocation->get(),
            'confidence-full' => $client->ipGeolocation->getWithConfidenceArea($ip, 'fr'),
            'confidence-min' => $client->ipGeolocation->getWithConfidenceArea(),
            'full-full' => $client->ipGeolocation->getFull($ip, 'fr'),
            'full-min' => $client->ipGeolocation->getFull(),
            'country-ip-full' => $client->ipGeolocation->getCountryByIp($ip, 'fr'),
            'country-ip-min' => $client->ipGeolocation->getCountryByIp(),
            'country-full' => $client->ipGeolocation->getCountryInfo('AU', 'fr'),
            'country-min' => $client->ipGeolocation->getCountryInfo('AU'),
            'hazard-full' => $client->ipGeolocation->getHazardReport($ip),
            'hazard-min' => $client->ipGeolocation->getHazardReport(),
            'risk-full' => $client->ipGeolocation->getUserRisk($ip),
            'risk-min' => $client->ipGeolocation->getUserRisk(),
            'asn-full' => $client->ipGeolocation->getAsnInfo($asn, 'fr'),
            'asn-min' => $client->ipGeolocation->getAsnInfo($asn),
            'net-ip-full' => $client->ipGeolocation->getNetworkByIp($ip, 'fr'),
            'net-ip-min' => $client->ipGeolocation->getNetworkByIp(),
            'tz-ip-full' => $client->ipGeolocation->getTimezoneByIp($ip, 60),
            'tz-ip-min' => $client->ipGeolocation->getTimezoneByIp(),
            'tz-id-full' => $client->ipGeolocation->getTimezoneByIanaId(BigDataCloudClient::EXAMPLE_TIME_ZONE, 60),
            'tz-id-min' => $client->ipGeolocation->getTimezoneByIanaId(BigDataCloudClient::EXAMPLE_TIME_ZONE),
            'ua' => $client->ipGeolocation->parseUserAgent('ExampleBrowser/1.0'),
            'asn-ext-full' => $client->networkEngineering->getAsnInfoFull($asn, 'fr', 5),
            'asn-ext-min' => $client->networkEngineering->getAsnInfoFull($asn),
            'recv-full' => $client->networkEngineering->getReceivingFrom($asn, 12, 4, 'fr'),
            'recv-min' => $client->networkEngineering->getReceivingFrom($asn),
            'transit-full' => $client->networkEngineering->getTransitTo($asn, 12, 4, 'fr'),
            'transit-min' => $client->networkEngineering->getTransitTo($asn),
            'rank-full' => $client->networkEngineering->getAsnRankList(15, 3, 'asn', 'desc', 'fr'),
            'rank-min' => $client->networkEngineering->getAsnRankList(),
            'prefix-full' => $client->networkEngineering->getBgpPrefixes($asn, false, 15, 3, true, 'bgpPrefix', 'desc', 'fr'),
            'prefix-min' => $client->networkEngineering->getBgpPrefixes(),
            'space' => $client->networkEngineering->getAddressSpaceStatsIpv4(),
            'cidr-full' => $client->networkEngineering->getNetworksByCidr(BigDataCloudClient::EXAMPLE_CIDR, 'fr', 2, 5, 1),
            'cidr-min' => $client->networkEngineering->getNetworksByCidr(BigDataCloudClient::EXAMPLE_CIDR),
            'tor-full' => $client->networkEngineering->getTorExitNodes(15, 3, 'countryCode', 'desc', 'fr'),
            'tor-min' => $client->networkEngineering->getTorExitNodes(),
            'email' => $client->verification->verifyEmail(BigDataCloudClient::EXAMPLE_EMAIL),
            'phone-full' => $client->verification->validatePhone(BigDataCloudClient::EXAMPLE_PHONE, BigDataCloudClient::EXAMPLE_COUNTRY_CODE, 'fr'),
            'phone-min' => $client->verification->validatePhone(BigDataCloudClient::EXAMPLE_PHONE, BigDataCloudClient::EXAMPLE_COUNTRY_CODE),
            'phone-ip-full' => $client->verification->validatePhoneByIp(BigDataCloudClient::EXAMPLE_PHONE, $ip, 'fr'),
            'phone-ip-min' => $client->verification->validatePhoneByIp(BigDataCloudClient::EXAMPLE_PHONE),
            'rev-full' => $client->reverseGeocoding->reverseGeocode($lat, $lon, 'fr'),
            'rev-min' => $client->reverseGeocoding->reverseGeocode($lat, $lon),
            'rev-tz-full' => $client->reverseGeocoding->reverseGeocodeWithTimezone($lat, $lon, 'fr'),
            'rev-tz-min' => $client->reverseGeocoding->reverseGeocodeWithTimezone($lat, $lon),
            'tz-loc-full' => $client->reverseGeocoding->getTimezoneByLocation($lat, $lon, 60),
            'tz-loc-min' => $client->reverseGeocoding->getTimezoneByLocation($lat, $lon),
        };
    }

    /**
     * @param array{method: string, url: string, headers: list<string>, timeout: int} $request
     * @param array<string, string> $query
     */
    private function assertRequest(array $request, string $path, array $query): void
    {
        self::assertSame('GET', $request['method']);
        self::assertSame(9, $request['timeout']);
        $parts = parse_url($request['url']);
        self::assertIsArray($parts);
        self::assertSame($path, $parts['path'] ?? null);
        self::assertSame('127.0.0.1', $parts['host'] ?? null);
        $actual = [];
        if (isset($parts['query'])) {
            parse_str($parts['query'], $actual);
        }
        self::assertSame($query, $actual);
        self::assertStringNotContainsString('test-key', $request['url']);
        self::assertDoesNotMatchRegularExpression('/[?&]key=/', $request['url']);
        self::assertContains('x-bdc-key: test-key', $request['headers']);
        self::assertContains('Accept: application/json', $request['headers']);
        $agent = null;
        foreach ($request['headers'] as $line) {
            if (str_starts_with($line, 'User-Agent: ')) {
                $agent = $line;
            }
        }
        self::assertNotNull($agent);
        self::assertStringContainsString('bigdatacloud-php/' . BigDataCloudClient::VERSION, (string) $agent);
    }

    /**
     * @param array<string, mixed> $fixture
     */
    private function assertMatches(object $model, array $fixture, string $path = ''): void
    {
        self::assertInstanceOf(JsonModel::class, $model, $path);
        self::assertSame($fixture, $model->raw, $path . 'raw');
        $properties = [];
        foreach ((new \ReflectionObject($model))->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
            $properties[$property->getName()] = $property->getValue($model);
        }
        $extra = $properties['extra'];
        self::assertIsArray($extra);
        unset($properties['raw'], $properties['extra']);
        foreach ($fixture as $key => $value) {
            if (!array_key_exists($key, $properties)) {
                self::assertArrayHasKey($key, $extra, $path . $key);
                self::assertSame($value, $extra[$key], $path . $key);
                continue;
            }
            $this->assertValue($properties[$key], $value, $path . $key);
        }
        foreach ($extra as $key => $unused) {
            self::assertArrayNotHasKey((string) $key, $properties, $path . 'extra ' . $key);
        }
    }

    private function assertValue(mixed $actual, mixed $expected, string $path): void
    {
        if (is_array($expected) && array_is_list($expected)) {
            self::assertIsArray($actual, $path);
            if ($actual !== [] && is_object($actual[0] ?? null)) {
                self::assertCount(count($expected), $actual, $path);
                foreach ($expected as $index => $item) {
                    self::assertIsArray($item, $path);
                    $this->assertMatches($actual[$index], $item, $path . '[' . $index . '].');
                }

                return;
            }
            self::assertSame($expected, $actual, $path);

            return;
        }
        if (is_array($expected)) {
            self::assertInstanceOf(JsonModel::class, $actual, $path);
            $this->assertMatches($actual, $expected, $path . '.');

            return;
        }
        if (is_int($expected) && is_float($actual)) {
            self::assertEquals($expected, $actual, $path);

            return;
        }
        if (is_int($expected) && is_string($actual) && $actual === (string) $expected) {
            return;
        }
        self::assertSame($expected, $actual, $path);
    }
}
