<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class CountryInfo
{
    public function __construct(
        public readonly string $isoAlpha2,
        public readonly string $isoAlpha3,
        public readonly int $m49Code,
        public readonly string $name,
        public readonly string $isoName,
        public readonly string $isoNameFull,
        public readonly string $unRegion,
        public readonly string $callingCode,
        public readonly string $countryFlagEmoji,
        public readonly Currency $currency,
        public readonly WBClassification $wbRegion,
        public readonly WBClassification $wbIncomeLevel,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isoAlpha2: (string) ($data['isoAlpha2'] ?? ''),
            isoAlpha3: (string) ($data['isoAlpha3'] ?? ''),
            m49Code: (int) ($data['m49Code'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            isoName: (string) ($data['isoName'] ?? ''),
            isoNameFull: (string) ($data['isoNameFull'] ?? ''),
            unRegion: (string) ($data['unRegion'] ?? ''),
            callingCode: (string) ($data['callingCode'] ?? ''),
            countryFlagEmoji: (string) ($data['countryFlagEmoji'] ?? ''),
            currency: Currency::fromArray($data['currency'] ?? []),
            wbRegion: WBClassification::fromArray($data['wbRegion'] ?? []),
            wbIncomeLevel: WBClassification::fromArray($data['wbIncomeLevel'] ?? []),
        );
    }
}
