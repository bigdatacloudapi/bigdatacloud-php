<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Risk band for an IP address. Unknown future values stay on extra and raw.
 *
 * Generated from endpoints.json (ROOT:user-risk). Regenerate with scripts/gen_php_models.py.
 */
class UserRisk extends JsonModel
{
    public function __construct(
        public readonly ?string $risk = null,
        public readonly ?string $description = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'risk',
            'description',
        ]);

        return new static(
            risk: self::asString($known['risk']),
            description: self::asString($known['description']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
