<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One announced prefix.
 *
 * Generated from endpoints.json (prefixes-list.prefixes[]). Regenerate with scripts/gen_php_models.py.
 */
class BgpPrefix extends JsonModel
{
    public function __construct(
        public readonly ?string $bgpPrefix = null,
        public readonly ?string $bgpPrefixNetworkAddress = null,
        public readonly ?string $bgpPrefixLastAddress = null,
        public readonly ?string $registryStatus = null,
        public readonly ?bool $isBogon = null,
        public readonly ?bool $isAnnounced = null,
        /** @var list<AsnSummary>|null */
        public readonly ?array $carriers = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'bgpPrefix',
            'bgpPrefixNetworkAddress',
            'bgpPrefixLastAddress',
            'registryStatus',
            'isBogon',
            'isAnnounced',
            'carriers',
        ]);

        return new static(
            bgpPrefix: self::asString($known['bgpPrefix']),
            bgpPrefixNetworkAddress: self::asString($known['bgpPrefixNetworkAddress']),
            bgpPrefixLastAddress: self::asString($known['bgpPrefixLastAddress']),
            registryStatus: self::asString($known['registryStatus']),
            isBogon: self::asBool($known['isBogon']),
            isAnnounced: self::asBool($known['isAnnounced']),
            carriers: self::decodeList($known['carriers'], AsnSummary::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
