<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for country-by-ip, including the nested country record.
 *
 * Generated from endpoints.json (ROOT:country-by-ip). Regenerate with scripts/gen_php_models.py.
 */
class CountryByIpResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $localityLanguageRequested = null,
        public readonly ?bool $isReachableGlobally = null,
        public readonly ?CountryInfo $country = null,
        public readonly ?string $lastUpdated = null,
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
            'lastUpdated',
        ]);

        return new static(
            ip: self::asString($known['ip']),
            localityLanguageRequested: self::asString($known['localityLanguageRequested']),
            isReachableGlobally: self::asBool($known['isReachableGlobally']),
            country: CountryInfo::fromNullable(self::objectArray($known['country'])),
            lastUpdated: self::asString($known['lastUpdated']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
