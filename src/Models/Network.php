<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class Network
{
    /** @param Carrier[] $carriers */
    public function __construct(
        public readonly string $registry,
        public readonly string $registryStatus,
        public readonly string $registeredCountry,
        public readonly string $registeredCountryName,
        public readonly string $organisation,
        public readonly string $bgpPrefix,
        public readonly string $asn,
        public readonly bool $isBogon,
        public readonly array $carriers,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            registry: (string) ($data['registry'] ?? ''),
            registryStatus: (string) ($data['registryStatus'] ?? ''),
            registeredCountry: (string) ($data['registeredCountry'] ?? ''),
            registeredCountryName: (string) ($data['registeredCountryName'] ?? ''),
            organisation: (string) ($data['organisation'] ?? ''),
            bgpPrefix: (string) ($data['bgpPrefix'] ?? ''),
            asn: (string) ($data['asn'] ?? ''),
            isBogon: (bool) ($data['isBogon'] ?? false),
            carriers: array_map(fn(array $c) => Carrier::fromArray($c), $data['carriers'] ?? []),
        );
    }
}
