<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Response for email-verify.
 *
 * Generated from endpoints.json (ROOT:email-verify). Regenerate with scripts/gen_php_models.py.
 */
class EmailVerificationResponse extends JsonModel
{
    public function __construct(
        public readonly ?string $inputData = null,
        public readonly ?bool $isValid = null,
        public readonly ?bool $isSyntaxValid = null,
        public readonly ?bool $isMailServerDefined = null,
        public readonly ?bool $isKnownSpammerDomain = null,
        public readonly ?bool $isDisposable = null,
        /** @var array<string, mixed> Full JSON object this model was decoded from. */
        public readonly array $raw = [],
        /** @var array<string, mixed> Keys this model does not recognise. */
        public readonly array $extra = [],
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
            'inputData',
            'isValid',
            'isSyntaxValid',
            'isMailServerDefined',
            'isKnownSpammerDomain',
            'isDisposable',
        ]);

        return new static(
            inputData: self::asString($known['inputData']),
            isValid: self::asBool($known['isValid']),
            isSyntaxValid: self::asBool($known['isSyntaxValid']),
            isMailServerDefined: self::asBool($known['isMailServerDefined']),
            isKnownSpammerDomain: self::asBool($known['isKnownSpammerDomain']),
            isDisposable: self::asBool($known['isDisposable']),
            raw: $data,
            extra: $extra,
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
