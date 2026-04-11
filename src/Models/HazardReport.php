<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class HazardReport
{
    public function __construct(
        public readonly bool $isKnownAsTorServer,
        public readonly bool $isKnownAsVpn,
        public readonly bool $isKnownAsProxy,
        public readonly bool $isKnownAsDatacenter,
        public readonly bool $isKnownAsBot,
        public readonly bool $isSpamhausDrop,
        public readonly bool $isSpamhausEdrop,
        public readonly bool $isSpamhausAsnDrop,
        public readonly bool $isBlacklistedUceprotect,
        public readonly bool $isBlacklistedBlocklistDe,
        public readonly bool $isBlacklistedAaTools,
        public readonly int $hostingLikelihood,
        public readonly bool $isHostingAsn,
        public readonly bool $isCellular,
        public readonly string $securityThreat,
        public readonly UserRisk $userRisk,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isKnownAsTorServer: (bool) ($data['isKnownAsTorServer'] ?? false),
            isKnownAsVpn: (bool) ($data['isKnownAsVpn'] ?? false),
            isKnownAsProxy: (bool) ($data['isKnownAsProxy'] ?? false),
            isKnownAsDatacenter: (bool) ($data['isKnownAsDatacenter'] ?? false),
            isKnownAsBot: (bool) ($data['isKnownAsBot'] ?? false),
            isSpamhausDrop: (bool) ($data['isSpamhausDrop'] ?? false),
            isSpamhausEdrop: (bool) ($data['isSpamhausEdrop'] ?? false),
            isSpamhausAsnDrop: (bool) ($data['isSpamhausAsnDrop'] ?? false),
            isBlacklistedUceprotect: (bool) ($data['isBlacklistedUceprotect'] ?? false),
            isBlacklistedBlocklistDe: (bool) ($data['isBlacklistedBlocklistDe'] ?? false),
            isBlacklistedAaTools: (bool) ($data['isBlacklistedAaTools'] ?? false),
            hostingLikelihood: (int) ($data['hostingLikelihood'] ?? 0),
            isHostingAsn: (bool) ($data['isHostingAsn'] ?? false),
            isCellular: (bool) ($data['isCellular'] ?? false),
            securityThreat: (string) ($data['securityThreat'] ?? ''),
            userRisk: UserRisk::fromArray($data['userRisk'] ?? []),
        );
    }
}
