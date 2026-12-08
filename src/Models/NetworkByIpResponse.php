<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for network-by-ip. totalAddresses is a decimal string.
 *
 * Generated from endpoints.json (ROOT:network-by-ip). Regenerate with scripts/gen_php_models.py.
 */
class NetworkByIpResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $registry = null,
        public readonly ?string $registryStatus = null,
        public readonly ?string $registeredCountry = null,
        public readonly ?string $registeredCountryName = null,
        public readonly ?string $organisation = null,
        public readonly ?bool $isReachableGlobally = null,
        public readonly ?bool $isBogon = null,
        public readonly ?string $bgpPrefix = null,
        public readonly ?string $bgpPrefixNetworkAddress = null,
        public readonly ?string $bgpPrefixLastAddress = null,
        public readonly ?string $totalAddresses = null,
        /** @var list<AsnInfo>|null */
        public readonly ?array $carriers = null,
        /** @var list<AsnSummary>|null */
        public readonly ?array $viaCarriers = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'ip',
            'registry',
            'registryStatus',
            'registeredCountry',
            'registeredCountryName',
            'organisation',
            'isReachableGlobally',
            'isBogon',
            'bgpPrefix',
            'bgpPrefixNetworkAddress',
            'bgpPrefixLastAddress',
            'totalAddresses',
            'carriers',
            'viaCarriers',
        ]);

        return new static(
            ip: self::asString($known['ip']),
            registry: self::asString($known['registry']),
            registryStatus: self::asString($known['registryStatus']),
            registeredCountry: self::asString($known['registeredCountry']),
            registeredCountryName: self::asString($known['registeredCountryName']),
            organisation: self::asString($known['organisation']),
            isReachableGlobally: self::asBool($known['isReachableGlobally']),
            isBogon: self::asBool($known['isBogon']),
            bgpPrefix: self::asString($known['bgpPrefix']),
            bgpPrefixNetworkAddress: self::asString($known['bgpPrefixNetworkAddress']),
            bgpPrefixLastAddress: self::asString($known['bgpPrefixLastAddress']),
            totalAddresses: self::asDecimal($known['totalAddresses']),
            carriers: self::decodeList($known['carriers'], AsnInfo::fromArray(...)),
            viaCarriers: self::decodeList($known['viaCarriers'], AsnSummary::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
