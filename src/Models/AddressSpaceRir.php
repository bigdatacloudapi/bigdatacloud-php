<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One regional registry inside an address-space distribution row. totalAddresses is a decimal string.
 *
 * Generated from endpoints.json (address-space-stats-ipv4.distribution[].rirs[]). Regenerate with scripts/gen_php_models.py.
 */
class AddressSpaceRir extends JsonModel
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $totalAddresses = null,
        public readonly ?int $totalAnnounced = null,
        public readonly ?int $totalBogon = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'name',
            'totalAddresses',
            'totalAnnounced',
            'totalBogon',
        ]);

        return new static(
            name: self::asString($known['name']),
            totalAddresses: self::asDecimal($known['totalAddresses']),
            totalAnnounced: self::asInt($known['totalAnnounced']),
            totalBogon: self::asInt($known['totalBogon']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
