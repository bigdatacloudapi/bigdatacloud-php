<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One Tor exit node.
 *
 * Generated from endpoints.json (tor-exit-nodes-list.nodes[]). Regenerate with scripts/gen_php_models.py.
 */
class TorExitNode extends JsonModel
{
    public function __construct(
        public readonly ?string $ip = null,
        public readonly ?string $countryName = null,
        public readonly ?string $countryCode = null,
        /** @var list<AsnInfo>|null */
        public readonly ?array $carriers = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'ip',
            'countryName',
            'countryCode',
            'carriers',
        ]);

        return new static(
            ip: self::asString($known['ip']),
            countryName: self::asString($known['countryName']),
            countryCode: self::asString($known['countryCode']),
            carriers: self::decodeList($known['carriers'], AsnInfo::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
