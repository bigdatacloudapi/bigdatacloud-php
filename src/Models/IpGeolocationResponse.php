<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for ip-geolocation.
 *
 * Generated from endpoints.json (ROOT:ip-geolocation). Regenerate with scripts/gen_php_models.py.
 */
class IpGeolocationResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $localityLanguageRequested = null,
        public readonly ?bool $isReachableGlobally = null,
        public readonly ?CountryInfo $country = null,
        public readonly ?Location $location = null,
        public readonly ?string $lastUpdated = null,
        public readonly ?Network $network = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'ip',
            'localityLanguageRequested',
            'isReachableGlobally',
            'country',
            'location',
            'lastUpdated',
            'network',
        ]);

        return new static(
            ip: self::asString($known['ip']),
            localityLanguageRequested: self::asString($known['localityLanguageRequested']),
            isReachableGlobally: self::asBool($known['isReachableGlobally']),
            country: CountryInfo::fromNullable(self::objectArray($known['country'])),
            location: Location::fromNullable(self::objectArray($known['location'])),
            lastUpdated: self::asString($known['lastUpdated']),
            network: Network::fromNullable(self::objectArray($known['network'])),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
