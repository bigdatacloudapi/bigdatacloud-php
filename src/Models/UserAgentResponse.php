<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class UserAgentResponse
{
    public function __construct(
        public readonly string $userAgentRaw,
        public readonly string $userAgentDisplay,
        public readonly string $userAgent,
        public readonly string $device,
        public readonly string $os,
        public readonly bool $isMobile,
        public readonly bool $isSpider,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userAgentRaw: (string) ($data['userAgentRaw'] ?? ''),
            userAgentDisplay: (string) ($data['userAgentDisplay'] ?? ''),
            userAgent: (string) ($data['userAgent'] ?? ''),
            device: (string) ($data['device'] ?? ''),
            os: (string) ($data['os'] ?? ''),
            isMobile: (bool) ($data['isMobile'] ?? false),
            isSpider: (bool) ($data['isSpider'] ?? false),
        );
    }
}
