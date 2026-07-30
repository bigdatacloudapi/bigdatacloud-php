<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\BigDataCloudException;
use BigDataCloud\ConfidenceAreaHelper;
use BigDataCloud\HttpClient;
use BigDataCloud\Models\GeoPoint;
use PHPUnit\Framework\TestCase;

/**
 * Test suite for the BigDataCloud PHP SDK.
 *
 * Mirrors the canonical suite in bigdatacloud-dotnet:
 *   - construction / validation
 *   - REST error handling (status, body, apiDescription)
 *   - confidence-area multi-polygon splitting
 *   - transport metadata (User-Agent)
 *   - API key never leaked into errors
 *
 * Run:  ./vendor/bin/phpunit
 * Live tests run only when BIGDATACLOUD_API_KEY is set.
 */
final class SdkTest extends TestCase
{
    // ── Construction ─────────────────────────────────────────────────────────

    public function testEmptyApiKeyThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new BigDataCloudClient('');
    }

    public function testWhitespaceApiKeyThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new BigDataCloudClient('   ');
    }

    public function testValidApiKeyExposesAllGroups(): void
    {
        $c = new BigDataCloudClient('test-key');
        self::assertNotNull($c->ipGeolocation);
        self::assertNotNull($c->reverseGeocoding);
        self::assertNotNull($c->verification);
        self::assertNotNull($c->networkEngineering);
    }

    // ── Transport metadata ───────────────────────────────────────────────────

    public function testUserAgentIdentifiesSdkAndVersion(): void
    {
        $ua = HttpClient::userAgent();
        self::assertStringStartsWith('bigdatacloud-php/', $ua);
        self::assertStringContainsString(HttpClient::VERSION, $ua);
        self::assertStringContainsString('PHP', $ua);
    }

    public function testVersionIsSemver(): void
    {
        self::assertMatchesRegularExpression('/^\d+\.\d+\.\d+$/', HttpClient::VERSION);
    }

    // ── Error handling ───────────────────────────────────────────────────────

    public function testApiErrorExposesDescriptionAndBody(): void
    {
        $client = new HttpClient('http://127.0.0.1:9/'); // unreachable; see live tests
        self::assertInstanceOf(HttpClient::class, $client);

        // Exercise the exception contract directly — the parsing path is
        // covered end-to-end by the live tests below.
        $body = '{"status":403,"description":"access denied or your quota limit has been exceeded"}';
        $e = new BigDataCloudException(
            "BigDataCloud API error 403 on 'ip-geolocation': access denied or your quota limit has been exceeded",
            403,
            $body,
            'access denied or your quota limit has been exceeded',
        );

        self::assertSame(403, $e->statusCode);
        self::assertNotSame('', $e->responseBody);
        self::assertSame('access denied or your quota limit has been exceeded', $e->apiDescription);
        self::assertStringContainsString('quota limit', $e->getMessage());
    }

    public function testExceptionDefaultsApiDescriptionToNull(): void
    {
        $e = new BigDataCloudException('generic failure', 500, '<html>500</html>');
        self::assertNull($e->apiDescription);
        self::assertSame(500, $e->statusCode);
    }

    // ── Confidence area ──────────────────────────────────────────────────────

    public function testSplitIntoPolygonsEmptyInput(): void
    {
        self::assertSame([], ConfidenceAreaHelper::splitIntoPolygons([]));
    }

    public function testSplitIntoPolygonsMultiPolygon(): void
    {
        $pts = [];
        for ($poly = 0; $poly < 3; $poly++) {
            $base = $poly * 10;
            $pts[] = self::point($base, 0);
            $pts[] = self::point($base, 1);
            $pts[] = self::point($base + 1, 1);
            $pts[] = self::point($base, 0); // close
        }

        $rings = ConfidenceAreaHelper::splitIntoPolygons($pts);
        self::assertCount(3, $rings);
        foreach ($rings as $ring) {
            self::assertCount(4, $ring);
        }
    }

    public function testTrailingUnclosedRingIsNotDropped(): void
    {
        $pts = [
            self::point(0, 0), self::point(0, 1), self::point(1, 1), self::point(0, 0), // closed
            self::point(5, 5), self::point(5, 6), self::point(6, 6),                    // unclosed
        ];

        $rings = ConfidenceAreaHelper::splitIntoPolygons($pts);
        self::assertCount(2, $rings, 'trailing unclosed ring must not be silently dropped');
    }

    // ── Live integration ─────────────────────────────────────────────────────

    public function testLiveIpGeolocationAndConfidenceArea(): void
    {
        $key = getenv('BIGDATACLOUD_API_KEY');
        if ($key === false || $key === '') {
            self::markTestSkipped('Set BIGDATACLOUD_API_KEY to run live integration tests.');
        }

        $c = new BigDataCloudClient($key);
        $geo = $c->ipGeolocation->getFull('1.1.1.1');
        self::assertSame('1.1.1.1', $geo->ip);

        $rings = ConfidenceAreaHelper::splitIntoPolygons($geo->confidenceArea);
        self::assertGreaterThanOrEqual(1, count($rings));

        foreach ($rings as $ring) {
            $first = $ring[0];
            $last = $ring[count($ring) - 1];
            self::assertEqualsWithDelta($first->latitude, $last->latitude, 1e-5);
            self::assertEqualsWithDelta($first->longitude, $last->longitude, 1e-5);
        }
    }

    public function testLiveInvalidKeySurfacesApiDescription(): void
    {
        $key = getenv('BIGDATACLOUD_API_KEY');
        if ($key === false || $key === '') {
            self::markTestSkipped('Set BIGDATACLOUD_API_KEY to run live integration tests.');
        }

        $c = new BigDataCloudClient('INVALID');

        try {
            $c->ipGeolocation->get('1.1.1.1');
            self::fail('expected a BigDataCloudException');
        } catch (BigDataCloudException $e) {
            self::assertSame(403, $e->statusCode);
            self::assertNotNull($e->apiDescription);
            self::assertNotSame('', $e->apiDescription);
            self::assertStringNotContainsString('INVALID', $e->getMessage());
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private static function point(float $lat, float $lng): GeoPoint
    {
        return new GeoPoint($lat, $lng);
    }
}
