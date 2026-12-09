<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Query;
use BigDataCloud\Models\EmailVerificationResponse;
use BigDataCloud\Models\PhoneValidationResponse;

/** Phone and email verification. Three public endpoints. */
class VerificationApi
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * Validate a phone number in a known country.
     * The wire name for $phoneNumber is `number`.
     */
    public function validatePhone(
        string $phoneNumber,
        string $countryCode,
        ?string $localityLanguage = null,
    ): PhoneValidationResponse {
        return PhoneValidationResponse::fromArray($this->http->get('/data/phone-number-validate', (new Query())
            ->requiredString('number', $phoneNumber)
            ->requiredString('countryCode', $countryCode)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /**
     * Validate a phone number, using an IP address for the country.
     * Omit $ip to use the caller. On a server, that is the server's address, so pass the end user's IP when you have it.
     */
    public function validatePhoneByIp(
        string $phoneNumber,
        ?string $ip = null,
        ?string $localityLanguage = null,
    ): PhoneValidationResponse {
        return PhoneValidationResponse::fromArray($this->http->get('/data/phone-number-validate-by-ip', (new Query())
            ->requiredString('number', $phoneNumber)
            ->optionalString('ip', $ip)
            ->optionalString('localityLanguage', $localityLanguage)
            ->all()));
    }

    /** Check an email address for syntax, a mail server, and disposable-domain status. */
    public function verifyEmail(string $emailAddress): EmailVerificationResponse
    {
        return EmailVerificationResponse::fromArray($this->http->get('/data/email-verify', (new Query())
            ->requiredString('emailAddress', $emailAddress)
            ->all()));
    }
}
