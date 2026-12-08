<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for user-agent-info.
 *
 * Generated from endpoints.json (ROOT:user-agent-info). Regenerate with scripts/gen_php_models.py.
 */
class UserAgentResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $device = null,
        public readonly ?string $os = null,
        public readonly ?string $userAgent = null,
        public readonly ?string $family = null,
        public readonly ?string $versionMajor = null,
        public readonly ?string $versionMinor = null,
        public readonly ?string $versionPatch = null,
        public readonly ?bool $isSpider = null,
        public readonly ?bool $isMobile = null,
        public readonly ?string $userAgentDisplay = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'device',
            'os',
            'userAgent',
            'family',
            'versionMajor',
            'versionMinor',
            'versionPatch',
            'isSpider',
            'isMobile',
            'userAgentDisplay',
        ]);

        return new static(
            device: self::asString($known['device']),
            os: self::asString($known['os']),
            userAgent: self::asString($known['userAgent']),
            family: self::asString($known['family']),
            versionMajor: self::asString($known['versionMajor']),
            versionMinor: self::asString($known['versionMinor']),
            versionPatch: self::asString($known['versionPatch']),
            isSpider: self::asBool($known['isSpider']),
            isMobile: self::asBool($known['isMobile']),
            userAgentDisplay: self::asString($known['userAgentDisplay']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
