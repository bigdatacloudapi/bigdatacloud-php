<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for address-space-stats-ipv4. totalAddresses is a decimal string.
 *
 * Generated from endpoints.json (ROOT:address-space-stats-ipv4). Regenerate with scripts/gen_php_models.py.
 */
class AddressSpaceStatsIpv4Response extends JsonModel
{
    public function __construct(
        public readonly ?string $totalAddresses = null,
        public readonly ?int $totalAnnounced = null,
        public readonly ?int $totalBogon = null,
        /** @var list<AddressSpaceDistribution>|null */
        public readonly ?array $distribution = null,
        public readonly ?string $updated = null,
        public readonly ?string $bgpDataTimeStamp = null,
        public readonly ?string $registryDataTimeStamp = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'totalAddresses',
            'totalAnnounced',
            'totalBogon',
            'distribution',
            'updated',
            'bgpDataTimeStamp',
            'registryDataTimeStamp',
        ]);

        return new static(
            totalAddresses: self::asDecimal($known['totalAddresses']),
            totalAnnounced: self::asInt($known['totalAnnounced']),
            totalBogon: self::asInt($known['totalBogon']),
            distribution: self::decodeList($known['distribution'], AddressSpaceDistribution::fromArray(...)),
            updated: self::asString($known['updated']),
            bgpDataTimeStamp: self::asString($known['bgpDataTimeStamp']),
            registryDataTimeStamp: self::asString($known['registryDataTimeStamp']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
