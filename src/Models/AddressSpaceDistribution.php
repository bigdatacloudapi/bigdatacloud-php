<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One row of the IPv4 address-space distribution. totalAddresses is a decimal string.
 *
 * Generated from endpoints.json (address-space-stats-ipv4.distribution[]). Regenerate with scripts/gen_php_models.py.
 */
class AddressSpaceDistribution extends JsonModel
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $totalAddresses = null,
        public readonly ?int $totalAnnounced = null,
        public readonly ?int $totalBogon = null,
        /** @var list<AddressSpaceRir>|null */
        public readonly ?array $rirs = null,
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
            'rirs',
        ]);

        return new static(
            name: self::asString($known['name']),
            totalAddresses: self::asDecimal($known['totalAddresses']),
            totalAnnounced: self::asInt($known['totalAnnounced']),
            totalBogon: self::asInt($known['totalBogon']),
            rirs: self::decodeList($known['rirs'], AddressSpaceRir::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
