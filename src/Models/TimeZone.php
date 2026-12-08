<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Time zone record shared by the time-zone endpoints and by geolocation responses.
 *
 * Generated from endpoints.json (ip-geolocation.location.timeZone, ip-geolocation-full.location.timeZone, ip-geolocation-with-confidence.location.timeZone). Regenerate with scripts/gen_php_models.py.
 */
class TimeZone extends JsonModel
{
    public function __construct(
        public readonly ?string $ianaTimeId = null,
        public readonly ?string $displayName = null,
        public readonly ?string $effectiveTimeZoneFull = null,
        public readonly ?string $effectiveTimeZoneShort = null,
        public readonly ?int $utcOffsetSeconds = null,
        public readonly ?string $utcOffset = null,
        public readonly ?bool $isDaylightSavingTime = null,
        public readonly ?string $localTime = null,
        public readonly ?string $utcTime = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'ianaTimeId',
            'displayName',
            'effectiveTimeZoneFull',
            'effectiveTimeZoneShort',
            'utcOffsetSeconds',
            'utcOffset',
            'isDaylightSavingTime',
            'localTime',
            'utcTime',
        ]);

        return new static(
            ianaTimeId: self::asString($known['ianaTimeId']),
            displayName: self::asString($known['displayName']),
            effectiveTimeZoneFull: self::asString($known['effectiveTimeZoneFull']),
            effectiveTimeZoneShort: self::asString($known['effectiveTimeZoneShort']),
            utcOffsetSeconds: self::asInt($known['utcOffsetSeconds']),
            utcOffset: self::asString($known['utcOffset']),
            isDaylightSavingTime: self::asBool($known['isDaylightSavingTime']),
            localTime: self::asString($known['localTime']),
            utcTime: self::asString($known['utcTime']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
