<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/** @param Carrier[] $carriers */
class NetworkByIpResponse
{
    public function __construct(
        public readonly string $ip,
        public readonly string $registry,
        public readonly string $registryStatus,
        public readonly string $registeredCountry,
        public readonly string $registeredCountryName,
        public readonly string $organisation,
        public readonly bool $isReachableGlobally,
        public readonly bool $isBogon,
        public readonly string $bgpPrefix,
        public readonly string $bgpPrefixNetworkAddress,
        public readonly string $bgpPrefixLastAddress,
        public readonly int $totalAddresses,
        public readonly array $carriers,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ip: (string) ($data['ip'] ?? ''),
            registry: (string) ($data['registry'] ?? ''),
            registryStatus: (string) ($data['registryStatus'] ?? ''),
            registeredCountry: (string) ($data['registeredCountry'] ?? ''),
            registeredCountryName: (string) ($data['registeredCountryName'] ?? ''),
            organisation: (string) ($data['organisation'] ?? ''),
            isReachableGlobally: (bool) ($data['isReachableGlobally'] ?? false),
            isBogon: (bool) ($data['isBogon'] ?? false),
            bgpPrefix: (string) ($data['bgpPrefix'] ?? ''),
            bgpPrefixNetworkAddress: (string) ($data['bgpPrefixNetworkAddress'] ?? ''),
            bgpPrefixLastAddress: (string) ($data['bgpPrefixLastAddress'] ?? ''),
            totalAddresses: (int) ($data['totalAddresses'] ?? 0),
            carriers: array_map(fn(array $c) => Carrier::fromArray($c), $data['carriers'] ?? []),
        );
    }
}
