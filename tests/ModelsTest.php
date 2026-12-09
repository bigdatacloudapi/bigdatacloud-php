<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\Models\CountryInfo;
use BigDataCloud\Models\HazardReport;
use PHPUnit\Framework\TestCase;

final class ModelsTest extends TestCase
{
    public function testMissingBooleansAndNumbersStayNull(): void
    {
        $report = HazardReport::fromArray([
            'isKnownAsVpn' => true,
            'isAnycast' => false,
            'hostingLikelihood' => 0,
        ]);

        self::assertTrue($report->isKnownAsVpn);
        self::assertFalse($report->isAnycast);
        self::assertSame(0, $report->hostingLikelihood);
        self::assertNull($report->isKnownAsTorServer);
        self::assertNull($report->isKnownAsProxy);
        self::assertNull($report->mailServerDomain);
        self::assertNull($report->iCloudPrivateRelay);
        self::assertSame('kept', HazardReport::fromArray(['zzUnknownFutureField' => 'kept'])->extra['zzUnknownFutureField']);
    }

    public function testNestedUnknownFieldsAreKept(): void
    {
        $country = CountryInfo::fromArray([
            'isoAlpha2' => 'AU',
            'currency' => ['code' => 'AUD', 'futureCoin' => 1],
            'zzNested' => true,
        ]);

        self::assertSame('AU', $country->isoAlpha2);
        self::assertNull($country->isIndependent);
        self::assertNull($country->geonameId);
        self::assertNotNull($country->currency);
        self::assertSame('AUD', $country->currency->code);
        self::assertNull($country->currency->minorUnits);
        self::assertSame(1, $country->currency->extra['futureCoin']);
        self::assertTrue($country->extra['zzNested']);
        self::assertArrayHasKey('zzNested', $country->getRaw());
        self::assertSame($country->raw, $country->getRaw());
    }
}
