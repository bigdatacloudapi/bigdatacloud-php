<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * ISO 4217 currency nested on a country record.
 *
 * Generated from endpoints.json (country-by-ip.country.currency, country-info.currency, ip-geolocation.country.currency). Regenerate with scripts/gen_php_models.py.
 */
class Currency extends JsonModel
{
    public function __construct(
        public readonly ?int $numericCode = null,
        public readonly ?string $code = null,
        public readonly ?string $name = null,
        public readonly ?int $minorUnits = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'numericCode',
            'code',
            'name',
            'minorUnits',
        ]);

        return new static(
            numericCode: self::asInt($known['numericCode']),
            code: self::asString($known['code']),
            name: self::asString($known['name']),
            minorUnits: self::asInt($known['minorUnits']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
