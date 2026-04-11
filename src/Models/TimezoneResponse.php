<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class TimezoneResponse
{
    public function __construct(
        public readonly string $ianaTimeId,
        public readonly string $displayName,
        public readonly string $utcOffset,
        public readonly int $utcOffsetSeconds,
        public readonly bool $isDaylightSavingTime,
        public readonly string $localTime,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ianaTimeId: (string) ($data['ianaTimeId'] ?? ''),
            displayName: (string) ($data['displayName'] ?? ''),
            utcOffset: (string) ($data['utcOffset'] ?? ''),
            utcOffsetSeconds: (int) ($data['utcOffsetSeconds'] ?? 0),
            isDaylightSavingTime: (bool) ($data['isDaylightSavingTime'] ?? false),
            localTime: (string) ($data['localTime'] ?? ''),
        );
    }
}
