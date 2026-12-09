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
        $previousServer = $_SERVER['BIGDATACLOUD_API_KEY'] ?? null;
        $previousEnv = $_ENV['BIGDATACLOUD_API_KEY'] ?? null;
        putenv('BIGDATACLOUD_API_KEY');
        unset($_ENV['BIGDATACLOUD_API_KEY'], $_SERVER['BIGDATACLOUD_API_KEY']);
        try {
            BigDataCloudClient::fromEnvironment();
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
            self::assertStringContainsString('BIGDATACLOUD_API_KEY', $e->getMessage());
        } finally {
            unset($_ENV['BIGDATACLOUD_API_KEY'], $_SERVER['BIGDATACLOUD_API_KEY']);
            if (is_string($previousServer)) {
                $_SERVER['BIGDATACLOUD_API_KEY'] = $previousServer;
            }
            if (is_string($previousEnv)) {
                $_ENV['BIGDATACLOUD_API_KEY'] = $previousEnv;
            }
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

    public function testExampleConstants(): void
    {
        self::assertSame('54.91.86.70', BigDataCloudClient::EXAMPLE_IP);
        self::assertSame('+61491570006', BigDataCloudClient::EXAMPLE_PHONE);
        self::assertSame('au', BigDataCloudClient::EXAMPLE_COUNTRY_CODE);
    }

    public function testHttpClientRejectsPathsOutsideThePublicSet(): void
    {
        $transport = new ArrayTransport();
        $http = new HttpClient('test-key', 'http://127.0.0.1', 30, 0, $transport, static function (int $microseconds): void {
        });
        $path = '/data/' . implode('-', ['not', 'a', 'public', 'endpoint']);
        try {
            $http->get($path);
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
        }
        self::assertSame([], $transport->requests);
    }

    public function testHttpClientRejectsKeyParameterRegardlessOfCase(): void
    {
        $transport = new ArrayTransport();
        $http = new HttpClient('test-key', 'http://127.0.0.1', 30, 0, $transport, static function (int $microseconds): void {
        });
        foreach (['key', 'Key', 'KEY'] as $name) {
            try {
                $http->get('/data/ip-geolocation', [$name => 'test-key', 'ip' => BigDataCloudClient::EXAMPLE_IP]);
                self::fail('expected a configuration error for ' . $name);
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Configuration, $e->kind, $name);
                self::assertStringNotContainsString('test-key', $e->getMessage());
            }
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
            fn () => $client->networkEngineering->getNetworksByCidr(BigDataCloudClient::EXAMPLE_CIDR, null, 0),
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

    public function testBaseUrlMustBeHttpsOrLoopback(): void
    {
        foreach (['ftp://example.test', 'http://example.test', 'http://bdc.test'] as $baseUrl) {
            try {
                new BigDataCloudClient('test-key', 30, $baseUrl);
                self::fail('expected a configuration error for ' . $baseUrl);
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Configuration, $e->kind, $baseUrl);
            }
        }
        foreach (['https://api-bdc.net', 'http://127.0.0.1', 'http://localhost', 'http://[::1]'] as $baseUrl) {
            $client = new BigDataCloudClient('test-key', 30, $baseUrl);
            self::assertNotNull($client->ipGeolocation, $baseUrl);
        }
    }

    public function testKeyWithControlCharactersIsRejectedWithoutEchoingIt(): void
    {
        $secret = "abc\r\nInjected";
        try {
            new BigDataCloudClient($secret, 0);
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Configuration, $e->kind);
            self::assertStringNotContainsString($secret, $e->getMessage());
            self::assertStringNotContainsString('abc', $e->getMessage());
            self::assertStringNotContainsString('Injected', $e->getMessage());
            self::assertStringNotContainsString($secret, $e->getTraceAsString());
            self::assertStringNotContainsString('Injected', $this->traceText($e));
        }
    }

    public function testConstructorTraceAndDebugOutputHideTheKey(): void
    {
        $secret = 'super-secret-key-value';
        try {
            new BigDataCloudClient($secret, 0);
            self::fail('expected a configuration error');
        } catch (BigDataCloudException $e) {
            self::assertStringNotContainsString($secret, $e->getMessage());
            self::assertStringNotContainsString($secret, $e->getTraceAsString());
            self::assertStringNotContainsString($secret, $this->traceText($e));
        }

        $client = new BigDataCloudClient($secret, 30, 'http://127.0.0.1');
        self::assertStringNotContainsString($secret, print_r($client, true));
        ob_start();
        var_dump($client);
        $dump = (string) ob_get_clean();
        self::assertStringNotContainsString($secret, $dump);
        try {
            $exported = var_export($client, true);
        } catch (\Throwable $exportError) {
            $exported = $exportError->getMessage();
        }
        self::assertStringNotContainsString($secret, $exported);
    }

    public function testFromEnvironmentReadsServerAndEnvBags(): void
    {
        $previous = getenv('BIGDATACLOUD_API_KEY');
        $previousServer = $_SERVER['BIGDATACLOUD_API_KEY'] ?? null;
        $previousEnv = $_ENV['BIGDATACLOUD_API_KEY'] ?? null;
        putenv('BIGDATACLOUD_API_KEY');
        unset($_ENV['BIGDATACLOUD_API_KEY'], $_SERVER['BIGDATACLOUD_API_KEY']);
        try {
            $_SERVER['BIGDATACLOUD_API_KEY'] = 'from-server';
            $client = BigDataCloudClient::fromEnvironment(30, 'http://127.0.0.1');
            self::assertStringNotContainsString('from-server', print_r($client, true));

            unset($_SERVER['BIGDATACLOUD_API_KEY']);
            $_ENV['BIGDATACLOUD_API_KEY'] = 'from-env-bag';
            $client = BigDataCloudClient::fromEnvironment(30, 'http://127.0.0.1');
            self::assertStringNotContainsString('from-env-bag', print_r($client, true));
        } finally {
            unset($_ENV['BIGDATACLOUD_API_KEY'], $_SERVER['BIGDATACLOUD_API_KEY']);
            if (is_string($previousServer)) {
                $_SERVER['BIGDATACLOUD_API_KEY'] = $previousServer;
            }
            if (is_string($previousEnv)) {
                $_ENV['BIGDATACLOUD_API_KEY'] = $previousEnv;
            }
            if (is_string($previous) && $previous !== '') {
                putenv('BIGDATACLOUD_API_KEY=' . $previous);
            }
        }
    }

    private function client(ArrayTransport $transport): BigDataCloudClient
    {
        return new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 0, $transport, static function (int $microseconds): void {
        });
    }

    private function traceText(BigDataCloudException $error): string
    {
        $text = $error->getTraceAsString();
        foreach ($error->getTrace() as $frame) {
            $text .= ' ' . print_r($frame['args'] ?? [], true);
        }

        return $text;
    }
}
