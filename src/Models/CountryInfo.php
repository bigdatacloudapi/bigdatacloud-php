<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Country record. Also nested under geolocation, phone validation, and country-by-ip.
 *
 * Generated from endpoints.json (country-by-ip.country, ROOT:country-info, ip-geolocation.country). Regenerate with scripts/gen_php_models.py.
 */
class CountryInfo extends JsonModel
{
    public function __construct(
        public readonly ?string $isoAlpha2 = null,
        public readonly ?string $isoAlpha3 = null,
        public readonly ?int $m49Code = null,
        public readonly ?string $name = null,
        public readonly ?string $isoName = null,
        public readonly ?string $isoNameFull = null,
        /** @var list<IsoAdminLanguage>|null */
        public readonly ?array $isoAdminLanguages = null,
        public readonly ?string $unRegion = null,
        public readonly ?Currency $currency = null,
        public readonly ?WBClassification $wbRegion = null,
        public readonly ?WBClassification $wbIncomeLevel = null,
        public readonly ?string $callingCode = null,
        public readonly ?string $countryFlagEmoji = null,
        public readonly ?string $wikidataId = null,
        public readonly ?int $geonameId = null,
        public readonly ?bool $isIndependent = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'isoAlpha2',
            'isoAlpha3',
            'm49Code',
            'name',
            'isoName',
            'isoNameFull',
            'isoAdminLanguages',
            'unRegion',
            'currency',
            'wbRegion',
            'wbIncomeLevel',
            'callingCode',
            'countryFlagEmoji',
            'wikidataId',
            'geonameId',
            'isIndependent',
        ]);

        return new static(
            isoAlpha2: self::asString($known['isoAlpha2']),
            isoAlpha3: self::asString($known['isoAlpha3']),
            m49Code: self::asInt($known['m49Code']),
            name: self::asString($known['name']),
            isoName: self::asString($known['isoName']),
            isoNameFull: self::asString($known['isoNameFull']),
            isoAdminLanguages: self::decodeList($known['isoAdminLanguages'], IsoAdminLanguage::fromArray(...)),
            unRegion: self::asString($known['unRegion']),
            currency: Currency::fromNullable(self::objectArray($known['currency'])),
            wbRegion: WBClassification::fromNullable(self::objectArray($known['wbRegion'])),
            wbIncomeLevel: WBClassification::fromNullable(self::objectArray($known['wbIncomeLevel'])),
            callingCode: self::asString($known['callingCode']),
            countryFlagEmoji: self::asString($known['countryFlagEmoji']),
            wikidataId: self::asString($known['wikidataId']),
            geonameId: self::asInt($known['geonameId']),
            isIndependent: self::asBool($known['isIndependent']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
