<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class IpGeolocationWithConfidenceAreaResponse
{
    /** @param GeoPoint[] $confidenceArea */
    public function __construct(
        public readonly string $ip,
        public readonly CountryInfo $country,
        public readonly Location $location,
        public readonly Network $network,
        public readonly string $confidence,
        public readonly array $confidenceArea,
        public readonly string $lastUpdated,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ip: (string) ($data['ip'] ?? ''),
            country: CountryInfo::fromArray($data['country'] ?? []),
            location: Location::fromArray($data['location'] ?? []),
            network: Network::fromArray($data['network'] ?? []),
            confidence: (string) ($data['confidence'] ?? ''),
            confidenceArea: array_map(fn(array $p) => GeoPoint::fromArray($p), $data['confidenceArea'] ?? []),
            lastUpdated: (string) ($data['lastUpdated'] ?? ''),
        );
    }
}
