<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class IpGeolocationResponse
{
    public function __construct(
        public readonly string $ip,
        public readonly CountryInfo $country,
        public readonly Location $location,
        public readonly Network $network,
        public readonly string $lastUpdated,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ip: (string) ($data['ip'] ?? ''),
            country: CountryInfo::fromArray($data['country'] ?? []),
            location: Location::fromArray($data['location'] ?? []),
            network: Network::fromArray($data['network'] ?? []),
            lastUpdated: (string) ($data['lastUpdated'] ?? ''),
        );
    }
}
