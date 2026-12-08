<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for phone-number-validate and phone-number-validate-by-ip.
 *
 * Generated from endpoints.json (ROOT:phone-number-validate, ROOT:phone-number-validate-by-ip). Regenerate with scripts/gen_php_models.py.
 */
class PhoneValidationResponse extends JsonModel
{
    public function __construct(
        public readonly ?bool $isValid = null,
        public readonly ?string $e164Format = null,
        public readonly ?string $internationalFormat = null,
        public readonly ?string $nationalFormat = null,
        public readonly ?string $location = null,
        public readonly ?string $lineType = null,
        public readonly ?CountryInfo $country = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'isValid',
            'e164Format',
            'internationalFormat',
            'nationalFormat',
            'location',
            'lineType',
            'country',
        ]);

        return new static(
            isValid: self::asBool($known['isValid']),
            e164Format: self::asString($known['e164Format']),
            internationalFormat: self::asString($known['internationalFormat']),
            nationalFormat: self::asString($known['nationalFormat']),
            location: self::asString($known['location']),
            lineType: self::asString($known['lineType']),
            country: CountryInfo::fromNullable(self::objectArray($known['country'])),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
