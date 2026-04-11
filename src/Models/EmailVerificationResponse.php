<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

class EmailVerificationResponse
{
    public function __construct(
        public readonly string $inputData,
        public readonly bool $isValid,
        public readonly bool $isSyntaxValid,
        public readonly bool $isMailServerDefined,
        public readonly bool $isKnownSpammerDomain,
        public readonly bool $isDisposable,
        public readonly bool $isValidForReceiving,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            inputData: (string) ($data['inputData'] ?? ''),
            isValid: (bool) ($data['isValid'] ?? false),
            isSyntaxValid: (bool) ($data['isSyntaxValid'] ?? false),
            isMailServerDefined: (bool) ($data['isMailServerDefined'] ?? false),
            isKnownSpammerDomain: (bool) ($data['isKnownSpammerDomain'] ?? false),
            isDisposable: (bool) ($data['isDisposable'] ?? false),
            isValidForReceiving: (bool) ($data['isValidForReceiving'] ?? false),
        );
    }
}
