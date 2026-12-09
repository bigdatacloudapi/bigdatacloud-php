<?php

declare(strict_types=1);

namespace BigDataCloud;

use BigDataCloud\Models\GeoPoint;

/**
 * Splits a confidence-area point list into closed polygon rings.
 *
 * The confidenceArea field may encode several polygons in one flat array.
 * Do not treat the whole array as a single ring.
 */
class ConfidenceAreaHelper
{
    /**
     * @param list<GeoPoint> $points
     * @return list<list<GeoPoint>> Each ring is closed (the first point equals the last).
     */
    public static function splitIntoPolygons(array $points): array
    {
        if ($points === []) {
            return [];
        }

        $polygons = [];
        $current = [];

        foreach ($points as $point) {
            if ($current !== []) {
                $first = $current[0];
                if (self::approxEqual($first->latitude, $point->latitude)
                    && self::approxEqual($first->longitude, $point->longitude)
                ) {
                    $current[] = $point;
                    if (count($current) >= 4) {
                        $polygons[] = $current;
                    }
                    $current = [];
                    continue;
                }
            }
            $current[] = $point;
        }

        if (count($current) >= 3) {
            $current[] = $current[0];
            $polygons[] = $current;
        }

        return $polygons;
    }

    /**
     * @param list<GeoPoint> $points
     */
    public static function isMultiPolygon(array $points): bool
    {
        return count(self::splitIntoPolygons($points)) > 1;
    }

    private static function approxEqual(?float $a, ?float $b): bool
    {
        if ($a === null || $b === null) {
            return false;
        }

        return abs($a - $b) < 1e-5;
    }
}
