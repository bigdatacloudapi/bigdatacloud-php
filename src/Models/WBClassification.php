<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * World Bank region or income level.
 *
 * Generated from endpoints.json (country-by-ip.country.wbRegion, country-by-ip.country.wbIncomeLevel, country-info.wbRegion). Regenerate with scripts/gen_php_models.py.
 */
class WBClassification extends JsonModel
{
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $iso2Code = null,
        public readonly ?string $value = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'id',
            'iso2Code',
            'value',
        ]);

        return new static(
            id: self::asString($known['id']),
            iso2Code: self::asString($known['iso2Code']),
            value: self::asString($known['value']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
