<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for asn-info-full.
 *
 * Generated from endpoints.json (ROOT:asn-info-full). Regenerate with scripts/gen_php_models.py.
 */
class AsnInfoFullResponse extends JsonModel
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
        public readonly ?int $totalReceivingFrom = null,
        public readonly ?int $rank = null,
        /** @var list<AsnSummary>|null */
        public readonly ?array $receivingFrom = null,
        public readonly ?string $rankText = null,
        public readonly ?int $totalTransitTo = null,
        /** @var list<AsnSummary>|null */
        public readonly ?array $transitTo = null,
        /** @var list<GeoPoint>|null */
        public readonly ?array $confidenceArea = null,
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
            'totalReceivingFrom',
            'rank',
            'receivingFrom',
            'rankText',
            'totalTransitTo',
            'transitTo',
            'confidenceArea',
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
            totalReceivingFrom: self::asInt($known['totalReceivingFrom']),
            rank: self::asInt($known['rank']),
            receivingFrom: self::decodeList($known['receivingFrom'], AsnSummary::fromArray(...)),
            rankText: self::asString($known['rankText']),
            totalTransitTo: self::asInt($known['totalTransitTo']),
            transitTo: self::decodeList($known['transitTo'], AsnSummary::fromArray(...)),
            confidenceArea: self::decodeList($known['confidenceArea'], GeoPoint::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
