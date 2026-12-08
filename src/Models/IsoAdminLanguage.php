<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One ISO 3166-1 administrative language.
 *
 * Generated from endpoints.json (country-by-ip.country.isoAdminLanguages[], country-info.isoAdminLanguages[], ip-geolocation.country.isoAdminLanguages[]). Regenerate with scripts/gen_php_models.py.
 */
class IsoAdminLanguage extends JsonModel
{
    public function __construct(
        public readonly ?string $isoAlpha3 = null,
        public readonly ?string $isoAlpha2 = null,
        public readonly ?string $isoName = null,
        public readonly ?string $nativeName = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'isoAlpha3',
            'isoAlpha2',
            'isoName',
            'nativeName',
        ]);

        return new static(
            isoAlpha3: self::asString($known['isoAlpha3']),
            isoAlpha2: self::asString($known['isoAlpha2']),
            isoName: self::asString($known['isoName']),
            nativeName: self::asString($known['nativeName']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
