<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One administrative or informative locality level.
 *
 * Generated from endpoints.json (ip-geolocation.location.localityInfo.administrative[], ip-geolocation.location.localityInfo.informative[], ip-geolocation-full.location.localityInfo.administrative[]). Regenerate with scripts/gen_php_models.py.
 */
class LocalityArea extends JsonModel
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?string $isoName = null,
        public readonly ?int $order = null,
        public readonly ?int $adminLevel = null,
        public readonly ?string $isoCode = null,
        public readonly ?string $wikidataId = null,
        public readonly ?int $geonameId = null,
        public readonly ?string $chinaAdminCode = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'name',
            'description',
            'isoName',
            'order',
            'adminLevel',
            'isoCode',
            'wikidataId',
            'geonameId',
            'chinaAdminCode',
        ]);

        return new static(
            name: self::asString($known['name']),
            description: self::asString($known['description']),
            isoName: self::asString($known['isoName']),
            order: self::asInt($known['order']),
            adminLevel: self::asInt($known['adminLevel']),
            isoCode: self::asString($known['isoCode']),
            wikidataId: self::asString($known['wikidataId']),
            geonameId: self::asInt($known['geonameId']),
            chinaAdminCode: self::asString($known['chinaAdminCode']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
