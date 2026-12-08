<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\BigDataCloudException;
use BigDataCloud\ErrorKind;
use BigDataCloud\HttpClient;
use BigDataCloud\TransportResponse;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testEmptyApiKeyThrowsConfiguration(): void
    {
        try {
            new BigDataCloudClient('   ');
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
            self::assertSame(0, $e->statusCode);
        }
    }

    public function testFromEnvironmentRequiresTheVariable(): void
    {
        $previous = getenv('BIGDATACLOUD_API_KEY');
        putenv('BIGDATACLOUD_API_KEY');
        try {
            BigDataCloudClient::fromEnvironment();
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
            self::assertStringContainsString('BIGDATACLOUD_API_KEY', $e->getMessage());
        } finally {
            if (is_string($previous) && $previous !== '') {
                putenv('BIGDATACLOUD_API_KEY=' . $previous);
            }
        }
    }

    public function testFromEnvironmentConstructs(): void
    {
        $previous = getenv('BIGDATACLOUD_API_KEY');
        putenv('BIGDATACLOUD_API_KEY=from-env');
        try {
            $client = BigDataCloudClient::fromEnvironment();
            self::assertNotNull($client->ipGeolocation);
            self::assertNotNull($client->networkEngineering);
            self::assertNotNull($client->verification);
            self::assertNotNull($client->reverseGeocoding);
        } finally {
            if (is_string($previous) && $previous !== '') {
                putenv('BIGDATACLOUD_API_KEY=' . $previous);
            } else {
                putenv('BIGDATACLOUD_API_KEY');
            }
        }
    }

    public function testUserAgentReadsTheSingleVersion(): void
    {
        $ua = HttpClient::userAgent();
        self::assertSame('2.0.0', BigDataCloudClient::VERSION);
        self::assertStringStartsWith('bigdatacloud-php/' . BigDataCloudClient::VERSION . ' (PHP ', $ua);
        self::assertStringEndsWith(')', $ua);
    }

    public function testExampleIpConstant(): void
    {
        self::assertSame('54.91.86.70', BigDataCloudClient::EXAMPLE_IP);
    }

    public function testRequestRejectsPathsOutsideData(): void
    {
        $transport = new ArrayTransport();
        $client = $this->client($transport);
        foreach (['/graphql/ip-geolocation', 'ip-geolocation', '/data', 'https://api-bdc.net/data/ip-geolocation'] as $path) {
            try {
                $client->request($path);
                self::fail('expected a configuration error for ' . $path);
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Configuration, $e->kind, $path);
            }
        }
        self::assertSame([], $transport->requests);
    }

    public function testRequestSendsHeaderAndQuery(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(200, '{"ok":true,"zzUnknownFutureField":"kept"}'),
        ]);
        $client = $this->client($transport);
        $body = $client->request('/data/ip-geolocation', ['ip' => BigDataCloudClient::EXAMPLE_IP, 'unused' => null]);
        self::assertSame('kept', $body['zzUnknownFutureField']);
        self::assertSame('GET', $transport->requests[0]['method']);
        self::assertStringContainsString('/data/ip-geolocation?ip=' . BigDataCloudClient::EXAMPLE_IP, $transport->requests[0]['url']);
        self::assertStringNotContainsString('unused', $transport->requests[0]['url']);
        self::assertContains('x-bdc-key: test-key', $transport->requests[0]['headers']);
        self::assertStringNotContainsString('test-key', $transport->requests[0]['url']);
    }

    public function testRequestRejectsKeyParameter(): void
    {
        $transport = new ArrayTransport();
        $client = $this->client($transport);
        try {
            $client->request('/data/ip-geolocation', ['ip' => BigDataCloudClient::EXAMPLE_IP, 'key' => 'test-key']);
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
            self::assertStringNotContainsString('test-key', $e->getMessage());
        }
        self::assertSame([], $transport->requests);
    }

    public function testInvalidArgumentsDoNotCallTheNetwork(): void
    {
        $transport = new ArrayTransport();
        $client = $this->client($transport);
        $calls = [
            fn () => $client->reverseGeocoding->reverseGeocode(90.1, 0),
            fn () => $client->reverseGeocoding->reverseGeocode(0, -180.1),
            fn () => $client->ipGeolocation->getAsnInfo('  '),
            fn () => $client->networkEngineering->getReceivingFrom(BigDataCloudClient::EXAMPLE_ASN, 51, 0),
            fn () => $client->networkEngineering->getReceivingFrom(BigDataCloudClient::EXAMPLE_ASN, 0, 0),
            fn () => $client->networkEngineering->getAsnRankList(1001),
            fn () => $client->networkEngineering->getAsnInfoFull(BigDataCloudClient::EXAMPLE_ASN, null, 51),
            fn () => $client->networkEngineering->getNetworksByCidr(BigDataCloudClient::EXAMPLE_CIDR, null, null, 21),
            fn () => $client->networkEngineering->getTorExitNodes(10, -1),
            fn () => $client->verification->verifyEmail(''),
            fn () => $client->ipGeolocation->parseUserAgent(''),
            fn () => $client->ipGeolocation->get(''),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                self::fail('expected a configuration error');
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Configuration, $e->kind);
            }
        }
        self::assertSame([], $transport->requests);
    }

    public function testCoordinateBoundsAreInclusive(): void
    {
        $body = (string) file_get_contents(__DIR__ . '/fixtures/reverse-geocode.json');
        $transport = new ArrayTransport([new TransportResponse(200, $body)]);
        $this->client($transport)->reverseGeocoding->reverseGeocode(-90, 180);
        self::assertCount(1, $transport->requests);
        $query = [];
        parse_str((string) parse_url($transport->requests[0]['url'], PHP_URL_QUERY), $query);
        self::assertSame('-90', $query['latitude']);
        self::assertSame('180', $query['longitude']);
    }

    public function testBaseUrlMustBeHttp(): void
    {
        $this->expectException(BigDataCloudException::class);
        new BigDataCloudClient('test-key', 30, 'ftp://example.test');
    }

    private function client(ArrayTransport $transport): BigDataCloudClient
    {
        return new BigDataCloudClient('test-key', 30, 'http://bdc.test', 0, $transport, static function (int $microseconds): void {
        });
    }
}
