<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for ip-geolocation-with-confidence.
 *
 * Generated from endpoints.json (ROOT:ip-geolocation-with-confidence). Regenerate with scripts/gen_php_models.py.
 */
class IpGeolocationWithConfidenceAreaResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $localityLanguageRequested = null,
        public readonly ?bool $isReachableGlobally = null,
        public readonly ?CountryInfo $country = null,
        public readonly ?Location $location = null,
        public readonly ?string $lastUpdated = null,
        public readonly ?Network $network = null,
        public readonly ?string $confidence = null,
        /** @var list<GeoPoint>|null */
        public readonly ?array $confidenceArea = null,
        public readonly ?int $deploymentExtentKm = null,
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
            'confidence',
            'confidenceArea',
            'deploymentExtentKm',
        ]);

        return new static(
            ip: self::asString($known['ip']),
            localityLanguageRequested: self::asString($known['localityLanguageRequested']),
            isReachableGlobally: self::asBool($known['isReachableGlobally']),
            country: CountryInfo::fromNullable(self::objectArray($known['country'])),
            location: Location::fromNullable(self::objectArray($known['location'])),
            lastUpdated: self::asString($known['lastUpdated']),
            network: Network::fromNullable(self::objectArray($known['network'])),
            confidence: self::asString($known['confidence']),
            confidenceArea: self::decodeList($known['confidenceArea'], GeoPoint::fromArray(...)),
            deploymentExtentKm: self::asInt($known['deploymentExtentKm']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
