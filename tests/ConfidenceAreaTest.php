<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\ConfidenceAreaHelper;
use BigDataCloud\Models\GeoPoint;
use PHPUnit\Framework\TestCase;

final class ConfidenceAreaTest extends TestCase
{
    public function testSplitIntoPolygonsEmptyInput(): void
    {
        self::assertSame([], ConfidenceAreaHelper::splitIntoPolygons([]));
    }

    public function testSplitIntoPolygonsMultiPolygon(): void
    {
        $points = [];
        for ($poly = 0; $poly < 3; $poly++) {
            $base = $poly * 10;
            $points[] = self::point($base, 0);
            $points[] = self::point($base, 1);
            $points[] = self::point($base + 1, 1);
            $points[] = self::point($base, 0);
        }

        $rings = ConfidenceAreaHelper::splitIntoPolygons($points);
        self::assertCount(3, $rings);
        self::assertTrue(ConfidenceAreaHelper::isMultiPolygon($points));
        foreach ($rings as $ring) {
            self::assertCount(4, $ring);
        }
    }

    public function testTrailingUnclosedRingIsNotDropped(): void
    {
        $points = [
            self::point(0, 0), self::point(0, 1), self::point(1, 1), self::point(0, 0),
            self::point(5, 5), self::point(5, 6), self::point(6, 6),
        ];

        $rings = ConfidenceAreaHelper::splitIntoPolygons($points);
        self::assertCount(2, $rings, 'trailing unclosed ring must not be silently dropped');
    }

    public function testNullCoordinatesDoNotCloseARing(): void
    {
        $points = [
            GeoPoint::fromArray(['latitude' => null, 'longitude' => null]),
            GeoPoint::fromArray(['latitude' => 1, 'longitude' => 1]),
            GeoPoint::fromArray(['latitude' => null, 'longitude' => null]),
        ];

        $rings = ConfidenceAreaHelper::splitIntoPolygons($points);
        self::assertCount(1, $rings);
    }

    private static function point(float $latitude, float $longitude): GeoPoint
    {
        return new GeoPoint($latitude, $longitude);
    }
}
