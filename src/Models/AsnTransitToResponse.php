<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One page of asn-info-transit-to.
 *
 * Generated from endpoints.json (ROOT:asn-info-transit-to). Regenerate with scripts/gen_php_models.py.
 */
class AsnTransitToResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $asn = null,
        public readonly ?int $asnNumeric = null,
        public readonly ?string $organisation = null,
        public readonly ?string $name = null,
        public readonly ?string $registry = null,
        public readonly ?string $registeredCountry = null,
        public readonly ?string $registeredCountryName = null,
        public readonly ?string $registrationDate = null,
        public readonly ?string $registrationLastChange = null,
        public readonly ?int $totalIpv4Addresses = null,
        public readonly ?int $totalIpv4Prefixes = null,
        public readonly ?int $totalIpv4BogonPrefixes = null,
        public readonly ?int $totalIpv6Prefixes = null,
        public readonly ?int $totalIpv6BogonPrefixes = null,
        public readonly ?int $rank = null,
        public readonly ?string $rankText = null,
        public readonly ?int $totalTransitTo = null,
        /** @var list<AsnSummary>|null */
        public readonly ?array $transitTo = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'asn',
            'asnNumeric',
            'organisation',
            'name',
            'registry',
            'registeredCountry',
            'registeredCountryName',
            'registrationDate',
            'registrationLastChange',
            'totalIpv4Addresses',
            'totalIpv4Prefixes',
            'totalIpv4BogonPrefixes',
            'totalIpv6Prefixes',
            'totalIpv6BogonPrefixes',
            'rank',
            'rankText',
            'totalTransitTo',
            'transitTo',
        ]);

        return new static(
            asn: self::asString($known['asn']),
            asnNumeric: self::asInt($known['asnNumeric']),
            organisation: self::asString($known['organisation']),
            name: self::asString($known['name']),
            registry: self::asString($known['registry']),
            registeredCountry: self::asString($known['registeredCountry']),
            registeredCountryName: self::asString($known['registeredCountryName']),
            registrationDate: self::asString($known['registrationDate']),
            registrationLastChange: self::asString($known['registrationLastChange']),
            totalIpv4Addresses: self::asInt($known['totalIpv4Addresses']),
            totalIpv4Prefixes: self::asInt($known['totalIpv4Prefixes']),
            totalIpv4BogonPrefixes: self::asInt($known['totalIpv4BogonPrefixes']),
            totalIpv6Prefixes: self::asInt($known['totalIpv6Prefixes']),
            totalIpv6BogonPrefixes: self::asInt($known['totalIpv6BogonPrefixes']),
            rank: self::asInt($known['rank']),
            rankText: self::asString($known['rankText']),
            totalTransitTo: self::asInt($known['totalTransitTo']),
            transitTo: self::decodeList($known['transitTo'], AsnSummary::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
