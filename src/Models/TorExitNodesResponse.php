<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * One page of tor-exit-nodes-list.
 *
 * Generated from endpoints.json (ROOT:tor-exit-nodes-list). Regenerate with scripts/gen_php_models.py.
 */
class TorExitNodesResponse extends JsonModel
{
    public function __construct(
        public readonly ?int $total = null,
        public readonly ?int $offset = null,
        public readonly ?int $batch = null,
        /** @var list<TorExitNode>|null */
        public readonly ?array $nodes = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'total',
            'offset',
            'batch',
            'nodes',
        ]);

        return new static(
            total: self::asInt($known['total']),
            offset: self::asInt($known['offset']),
            batch: self::asInt($known['batch']),
            nodes: self::decodeList($known['nodes'], TorExitNode::fromArray(...)),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
