<?php

declare(strict_types=1);

namespace BigDataCloud;

use BigDataCloud\Models\GeoPoint;

/**
 * Helper for working with confidence area point arrays.
 *
 * The confidenceArea field may encode multiple polygons in a flat array.
 * Do NOT treat the entire array as a single polygon ring.
 */
class ConfidenceAreaHelper
{
    /**
     * Splits a flat confidence area point list into individual closed polygon rings.
     *
     * @param  GeoPoint[] $points The raw confidenceArea from the API.
     * @return GeoPoint[][] Array of polygon rings. Each ring is closed (first === last point).
     */
    public static function splitIntoPolygons(array $points): array
    {
        if (empty($points)) {
            return [];
        }

        $polygons = [];
        $current = [];

        foreach ($points as $point) {
            if (!empty($current)) {
                $first = $current[0];
                if (self::approxEqual($first->latitude, $point->latitude) &&
                    self::approxEqual($first->longitude, $point->longitude)) {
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

        // Handle unclosed trailing polygon
        if (count($current) >= 3) {
            $current[] = $current[0];
            $polygons[] = $current;
        }

        return $polygons;
    }

    /** Returns true when the confidence area encodes more than one polygon. */
    public static function isMultiPolygon(array $points): bool
    {
        return count(self::splitIntoPolygons($points)) > 1;
    }

    private static function approxEqual(float $a, float $b): bool
    {
        return abs($a - $b) < 1e-5;
    }
}
