<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Hazard report. isAnycast is a nullable boolean because the field may be absent.
 *
 * Generated from endpoints.json (ROOT:hazard-report, ip-geolocation-full.hazardReport). Regenerate with scripts/gen_php_models.py.
 */
class HazardReport extends JsonModel
{
    public function __construct(
        public readonly ?bool $isKnownAsTorServer = null,
        public readonly ?bool $isKnownAsVpn = null,
        public readonly ?bool $isKnownAsProxy = null,
        public readonly ?bool $isSpamhausDrop = null,
        public readonly ?bool $isSpamhausEdrop = null,
        public readonly ?bool $isSpamhausAsnDrop = null,
        public readonly ?bool $isBlacklistedUceprotect = null,
        public readonly ?bool $isBlacklistedBlocklistDe = null,
        public readonly ?bool $isKnownAsMailServer = null,
        public readonly ?string $mailServerDomain = null,
        public readonly ?bool $isKnownAsPublicRouter = null,
        public readonly ?bool $isBogon = null,
        public readonly ?bool $isUnreachable = null,
        public readonly ?int $hostingLikelihood = null,
        public readonly ?bool $isHostingAsn = null,
        public readonly ?bool $isCellular = null,
        public readonly ?bool $iCloudPrivateRelay = null,
        public readonly ?bool $isAnycast = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'isKnownAsTorServer',
            'isKnownAsVpn',
            'isKnownAsProxy',
            'isSpamhausDrop',
            'isSpamhausEdrop',
            'isSpamhausAsnDrop',
            'isBlacklistedUceprotect',
            'isBlacklistedBlocklistDe',
            'isKnownAsMailServer',
            'mailServerDomain',
            'isKnownAsPublicRouter',
            'isBogon',
            'isUnreachable',
            'hostingLikelihood',
            'isHostingAsn',
            'isCellular',
            'iCloudPrivateRelay',
            'isAnycast',
        ]);

        return new static(
            isKnownAsTorServer: self::asBool($known['isKnownAsTorServer']),
            isKnownAsVpn: self::asBool($known['isKnownAsVpn']),
            isKnownAsProxy: self::asBool($known['isKnownAsProxy']),
            isSpamhausDrop: self::asBool($known['isSpamhausDrop']),
            isSpamhausEdrop: self::asBool($known['isSpamhausEdrop']),
            isSpamhausAsnDrop: self::asBool($known['isSpamhausAsnDrop']),
            isBlacklistedUceprotect: self::asBool($known['isBlacklistedUceprotect']),
            isBlacklistedBlocklistDe: self::asBool($known['isBlacklistedBlocklistDe']),
            isKnownAsMailServer: self::asBool($known['isKnownAsMailServer']),
            mailServerDomain: self::asString($known['mailServerDomain']),
            isKnownAsPublicRouter: self::asBool($known['isKnownAsPublicRouter']),
            isBogon: self::asBool($known['isBogon']),
            isUnreachable: self::asBool($known['isUnreachable']),
            hostingLikelihood: self::asInt($known['hostingLikelihood']),
            isHostingAsn: self::asBool($known['isHostingAsn']),
            isCellular: self::asBool($known['isCellular']),
            iCloudPrivateRelay: self::asBool($known['iCloudPrivateRelay']),
            isAnycast: self::asBool($known['isAnycast']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
