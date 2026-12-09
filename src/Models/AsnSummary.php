<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Short ASN summary used for peers, transit, via-carriers, and rank-list rows.
 *
 * Generated from endpoints.json (ip-geolocation.network.viaCarriers[], ip-geolocation-full.network.viaCarriers[], ip-geolocation-with-confidence.network.viaCarriers[]). Regenerate with scripts/gen_php_models.py.
 */
class AsnSummary extends JsonModel
{
    public function __construct(
        public readonly ?string $asn = null,
        public readonly ?int $asnNumeric = null,
        public readonly ?string $organisation = null,
        public readonly ?string $name = null,
        public readonly ?string $registry = null,
        public readonly ?string $registeredCountry = null,
        public readonly ?string $registeredCountryName = null,
        public readonly ?int $totalIpv4Addresses = null,
        public readonly ?int $rank = null,
        public readonly ?string $rankText = null,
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
            'totalIpv4Addresses',
            'rank',
            'rankText',
        ]);

        return new static(
            asn: self::asString($known['asn']),
            asnNumeric: self::asInt($known['asnNumeric']),
            organisation: self::asString($known['organisation']),
            name: self::asString($known['name']),
            registry: self::asString($known['registry']),
            registeredCountry: self::asString($known['registeredCountry']),
            registeredCountryName: self::asString($known['registeredCountryName']),
            totalIpv4Addresses: self::asInt($known['totalIpv4Addresses']),
            rank: self::asInt($known['rank']),
            rankText: self::asString($known['rankText']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
