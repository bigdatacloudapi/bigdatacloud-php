<?php

declare(strict_types=1);

namespace BigDataCloud\Api;

use BigDataCloud\HttpClient;
use BigDataCloud\Models\{PhoneValidationResponse, EmailVerificationResponse};

/** Phone & Email Verification package — 3 endpoints. */
class VerificationApi
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly string $apiKey,
    ) {}

    /**
     * Validates a phone number. countryCode (e.g. 'AU') is required.
     * If you know the caller's IP but not their country, use validatePhoneByIp() instead.
     */
    public function validatePhone(string $phoneNumber, string $countryCode): PhoneValidationResponse
    {
        if (trim($phoneNumber) === '') {
            throw new \InvalidArgumentException('phoneNumber must not be empty.');
        }
        if (trim($countryCode) === '') {
            throw new \InvalidArgumentException(
                'countryCode is required for validatePhone (e.g. "AU"). ' .
                'If you know the caller\'s IP, use validatePhoneByIp() instead.'
            );
        }
        return PhoneValidationResponse::fromArray($this->http->get('phone-number-validate', $this->auth([
            'number' => $phoneNumber, 'countryCode' => $countryCode,
        ])));
    }

    /**
     * Validates a phone number using ip for country detection.
     * ip must be the end user's IP address — never the server's.
     */
    public function validatePhoneByIp(string $phoneNumber, string $ip): PhoneValidationResponse
    {
        if (trim($phoneNumber) === '') {
            throw new \InvalidArgumentException('phoneNumber must not be empty.');
        }
        if (trim($ip) === '') {
            throw new \InvalidArgumentException(
                'ip is required for validatePhoneByIp — pass the end user\'s IP. ' .
                'If you know the country, use validatePhone() with countryCode instead.'
            );
        }
        return PhoneValidationResponse::fromArray($this->http->get('phone-number-validate-by-ip', $this->auth([
            'number' => $phoneNumber, 'ip' => $ip,
        ])));
    }

    /** Verifies an email address — checks syntax, mail server, and disposable status. */
    public function verifyEmail(string $emailAddress): EmailVerificationResponse
    {
        if (trim($emailAddress) === '') {
            throw new \InvalidArgumentException('emailAddress must not be empty.');
        }
        return EmailVerificationResponse::fromArray($this->http->get('email-verify', $this->auth([
            'emailAddress' => $emailAddress,
        ])));
    }

    private function auth(array $params): array
    {
        return array_merge($params, ['key' => $this->apiKey]);
    }
}
