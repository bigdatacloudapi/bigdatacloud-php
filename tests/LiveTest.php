<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\BigDataCloudException;
use BigDataCloud\ErrorKind;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Header authentication against the live API. Skipped unless BIGDATACLOUD_API_KEY is set.
 */
#[Group('live')]
final class LiveTest extends TestCase
{
    public function testIpGeolocation(): void
    {
        $geo = $this->client()->ipGeolocation->get(BigDataCloudClient::EXAMPLE_IP);
        self::assertNotNull($geo->ip);
        self::assertNotNull($geo->country);
    }

    public function testHazardReportLogsAnycast(): void
    {
        $client = $this->client();
        $report = $client->ipGeolocation->getHazardReport(BigDataCloudClient::EXAMPLE_IP);
        $full = $client->ipGeolocation->getFull(BigDataCloudClient::EXAMPLE_IP);
        $top = json_encode($report->isAnycast);
        $nested = json_encode($full->hazardReport?->isAnycast);
        fwrite(STDERR, "hazardReport.isAnycast={$top} full.hazardReport.isAnycast={$nested}\n");
        self::assertTrue($report->isAnycast === null || is_bool($report->isAnycast));
        self::assertTrue($full->hazardReport === null || $full->hazardReport->isAnycast === null || is_bool($full->hazardReport->isAnycast));
    }

    public function testReverseGeocode(): void
    {
        $place = $this->client()->reverseGeocoding->reverseGeocode(
            BigDataCloudClient::EXAMPLE_LATITUDE,
            BigDataCloudClient::EXAMPLE_LONGITUDE,
        );
        self::assertTrue($place->countryName !== null || $place->city !== null);
    }

    public function testAsnInfo(): void
    {
        $asn = $this->client()->ipGeolocation->getAsnInfo(BigDataCloudClient::EXAMPLE_ASN);
        self::assertNotNull($asn->asn);
    }

    public function testCountryInfo(): void
    {
        $country = $this->client()->ipGeolocation->getCountryInfo('AU');
        self::assertSame('AU', $country->isoAlpha2);
    }

    public function testInvalidKeyDoesNotLeakTheKey(): void
    {
        $this->client();
        $bogus = 'not-a-real-key';
        $client = new BigDataCloudClient($bogus);
        try {
            $client->ipGeolocation->get(BigDataCloudClient::EXAMPLE_IP);
            self::fail('expected an error');
        } catch (BigDataCloudException $e) {
            self::assertSame(403, $e->statusCode);
            self::assertContains($e->kind, [ErrorKind::InvalidKey, ErrorKind::AccessDenied, ErrorKind::QuotaExceeded]);
            self::assertStringNotContainsString($bogus, $e->getMessage());
            self::assertStringNotContainsString($bogus, $e->responseBody);
        }
    }

    private function client(): BigDataCloudClient
    {
        $key = getenv('BIGDATACLOUD_API_KEY');
        if (!is_string($key) || trim($key) === '') {
            self::markTestSkipped('Set BIGDATACLOUD_API_KEY to run live tests.');
        }

        return BigDataCloudClient::fromEnvironment();
    }
}
