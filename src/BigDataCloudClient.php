<?php

declare(strict_types=1);

namespace BigDataCloud;

use BigDataCloud\Api\IpGeolocationApi;
use BigDataCloud\Api\NetworkEngineeringApi;
use BigDataCloud\Api\ReverseGeocodingApi;
use BigDataCloud\Api\VerificationApi;

/**
 * Official PHP client for the BigDataCloud APIs.
 *
 * Requires 64-bit PHP. The example address is BigDataCloudClient::EXAMPLE_IP.
 * Change that constant, then the README quick-start, if a different address is chosen.
 */
class BigDataCloudClient
{
    /**
     * Runtime version. It must match the release tag without the leading v
     * (tag v2.0.0, this constant 2.0.0). The release workflow checks that
     * before it publishes.
     */
    public const VERSION = '2.0.0';

    /** Example IP. Keep this as the single code constant. */
    public const EXAMPLE_IP = '54.91.86.70';

    public const EXAMPLE_ASN = 'AS14618';
    public const EXAMPLE_LATITUDE = -34.93129;
    public const EXAMPLE_LONGITUDE = 138.59669;
    public const EXAMPLE_CIDR = '8.0.0.0/8';
    public const EXAMPLE_TIME_ZONE = 'Australia/Sydney';
    public const EXAMPLE_EMAIL = 'support@bigdatacloud.com';

    /** Example phone, always in international form. */
    public const EXAMPLE_PHONE = '+61491570006';

    /** Country code for {@see EXAMPLE_PHONE}. Not used by the other examples. */
    public const EXAMPLE_COUNTRY_CODE = 'au';

    public readonly IpGeolocationApi $ipGeolocation;
    public readonly NetworkEngineeringApi $networkEngineering;
    public readonly VerificationApi $verification;
    public readonly ReverseGeocodingApi $reverseGeocoding;

    private readonly HttpClient $http;

    /**
     * @param callable(int): void|null $sleeper Delay hook used by retries. Null sleeps for real.
     */
    public function __construct(
        #[\SensitiveParameter]
        string $apiKey,
        int $timeoutSeconds = 30,
        ?string $baseUrl = null,
        int $maxRetries = 2,
        ?Transport $transport = null,
        ?callable $sleeper = null,
    ) {
        $apiKey = self::normaliseKey($apiKey);
        if ($timeoutSeconds < 1) {
            throw BigDataCloudException::configuration('Timeout must be at least 1 second.');
        }
        if ($maxRetries < 0) {
            throw BigDataCloudException::configuration('maxRetries must be zero or greater.');
        }

        $resolvedBase = rtrim($baseUrl ?? HttpClient::DEFAULT_BASE_URL, '/');
        self::assertBaseUrl($resolvedBase);

        $this->http = new HttpClient(
            $apiKey,
            $resolvedBase,
            $timeoutSeconds,
            $maxRetries,
            $transport,
            $sleeper,
        );
        $this->ipGeolocation = new IpGeolocationApi($this->http);
        $this->networkEngineering = new NetworkEngineeringApi($this->http);
        $this->verification = new VerificationApi($this->http);
        $this->reverseGeocoding = new ReverseGeocodingApi($this->http);
    }

    /**
     * Reads BIGDATACLOUD_API_KEY. Fails before any request when the variable is missing.
     *
     * @param callable(int): void|null $sleeper
     */
    public static function fromEnvironment(
        int $timeoutSeconds = 30,
        ?string $baseUrl = null,
        int $maxRetries = 2,
        ?Transport $transport = null,
        ?callable $sleeper = null,
    ): self {
        $key = self::environmentValue('BIGDATACLOUD_API_KEY');
        if ($key === null) {
            throw BigDataCloudException::configuration('BIGDATACLOUD_API_KEY is not set.');
        }

        return new self($key, $timeoutSeconds, $baseUrl, $maxRetries, $transport, $sleeper);
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'version' => self::VERSION,
            'ipGeolocation' => $this->ipGeolocation,
            'networkEngineering' => $this->networkEngineering,
            'verification' => $this->verification,
            'reverseGeocoding' => $this->reverseGeocoding,
        ];
    }

    private static function normaliseKey(#[\SensitiveParameter] string $apiKey): string
    {
        $apiKey = trim($apiKey);
        if ($apiKey === '') {
            throw BigDataCloudException::configuration('The API key must not be empty.');
        }
        if (preg_match('/^[\x21-\x7E]+$/', $apiKey) !== 1) {
            throw BigDataCloudException::configuration('The API key contains a character that is not allowed.');
        }

        return $apiKey;
    }

    private static function assertBaseUrl(string $baseUrl): void
    {
        $scheme = parse_url($baseUrl, PHP_URL_SCHEME);
        $host = parse_url($baseUrl, PHP_URL_HOST);
        if ($scheme === 'https') {
            return;
        }
        if ($scheme === 'http' && is_string($host) && self::isLoopback($host)) {
            return;
        }

        throw BigDataCloudException::configuration(
            'The base URL must use https, or http on a loopback host.'
        );
    }

    private static function isLoopback(string $host): bool
    {
        $host = strtolower(trim($host, '[]'));

        return $host === 'localhost' || $host === '127.0.0.1' || $host === '::1';
    }

    private static function environmentValue(string $name): ?string
    {
        $value = getenv($name);
        if (is_string($value) && trim($value) !== '') {
            return $value;
        }
        foreach ([$_ENV, $_SERVER] as $bag) {
            if (isset($bag[$name]) && is_string($bag[$name]) && trim($bag[$name]) !== '') {
                return $bag[$name];
            }
        }

        return null;
    }
}
