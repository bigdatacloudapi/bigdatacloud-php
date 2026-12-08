<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\TransportResponse;
use PHPUnit\Framework\TestCase;

final class Ipv6CountsTest extends TestCase
{
    public function testConfidenceResponseKeepsTheAddressCount(): void
    {
        $body = (string) file_get_contents(__DIR__ . '/fixtures/ipv6-with-confidence.json');
        $client = new BigDataCloudClient('test-key', 9, 'http://bdc.test', 0, new ArrayTransport([
            new TransportResponse(200, $body),
        ]), static function (int $microseconds): void {
        });

        $geo = $client->ipGeolocation->getWithConfidenceArea('2001:db8:4860::8888');

        self::assertIsString($geo->network?->totalAddresses);
        self::assertSame('4835703278458516698824704', $geo->network?->totalAddresses);
        self::assertNotSame('0', $geo->network?->totalAddresses);
        self::assertSame('4835703278458516698824704', $geo->network?->getRaw()['totalAddresses'] ?? null);
    }

    public function testNetworkByCidrKeepsTheAddressCounts(): void
    {
        $body = (string) file_get_contents(__DIR__ . '/fixtures/ipv6-network-by-cidr.json');
        $client = new BigDataCloudClient('test-key', 9, 'http://bdc.test', 0, new ArrayTransport([
            new TransportResponse(200, $body),
        ]), static function (int $microseconds): void {
        });

        $result = $client->networkEngineering->getNetworksByCidr('2001:db8::/32');
        $first = $result->networks[0] ?? null;
        $second = $result->networks[1] ?? null;

        self::assertNotNull($first);
        self::assertNotNull($second);
        self::assertSame('39614081257132168796771975168', $first->totalAnnounced);
        self::assertSame('39614081257132168796771975168', $first->size);
        self::assertSame('39614081257132168796771975168', $second->totalAddresses);
        self::assertNotSame('0', $first->totalAnnounced);
        self::assertNotSame('0', $first->size);
        self::assertNotSame('0', $second->totalAddresses);
        self::assertSame('39614081257132168796771975168', $first->getRaw()['totalAnnounced'] ?? null);
        self::assertSame('39614081257132168796771975168', $first->getRaw()['size'] ?? null);
        self::assertSame('39614081257132168796771975168', $second->getRaw()['totalAddresses'] ?? null);
    }
}
