<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for network-by-cidr.
 *
 * Generated from endpoints.json (ROOT:network-by-cidr). Regenerate with scripts/gen_php_models.py.
 */
class NetworkByCidrResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $parent = null,
        /** @var list<CidrNetwork>|null */
        public readonly ?array $networks = null,
        public readonly ?NetworkDetail $network = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'cidr',
            'parent',
            'networks',
            'network',
        ]);

        return new static(
            cidr: self::asString($known['cidr']),
            parent: self::asString($known['parent']),
            networks: self::decodeList($known['networks'], CidrNetwork::fromArray(...)),
            network: NetworkDetail::fromNullable(self::objectArray($known['network'])),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
