<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Administrative and informative locality levels.
 *
 * Generated from endpoints.json (ip-geolocation.location.localityInfo, ip-geolocation-full.location.localityInfo, ip-geolocation-with-confidence.location.localityInfo). Regenerate with scripts/gen_php_models.py.
 */
class LocalityInfo extends JsonModel
{
    public function __construct(
        /** @var list<LocalityArea>|null */
        public readonly ?array $administrative = null,
        /** @var list<LocalityArea>|null */
        public readonly ?array $informative = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'administrative',
            'informative',
        ]);

        return new static(
            administrative: self::decodeList($known['administrative'], LocalityArea::fromArray(...)),
            informative: self::decodeList($known['informative'], LocalityArea::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
