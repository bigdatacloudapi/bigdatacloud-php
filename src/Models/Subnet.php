<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One subnet row inside a CIDR network.
 *
 * Generated from endpoints.json (network-by-cidr.network.subnets[]). Regenerate with scripts/gen_php_models.py.
 */
class Subnet extends JsonModel
{
    public function __construct(
        public readonly ?string $startAddress = null,
        public readonly ?string $endAddress = null,
        public readonly ?string $organisation = null,
        public readonly ?string $registeredCountry = null,
        public readonly ?string $registeredCountryName = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'startAddress',
            'endAddress',
            'organisation',
            'registeredCountry',
            'registeredCountryName',
        ]);

        return new static(
            startAddress: self::asString($known['startAddress']),
            endAddress: self::asString($known['endAddress']),
            organisation: self::asString($known['organisation']),
            registeredCountry: self::asString($known['registeredCountry']),
            registeredCountryName: self::asString($known['registeredCountryName']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
