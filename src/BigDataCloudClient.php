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
 * The example address below is pending approval. Change this constant, then the
 * README quick-start, if a different address is chosen.
 */
class BigDataCloudClient
{
    /**
     * Runtime version. It must match the release tag without the leading v
     * (tag v2.0.0, this constant 2.0.0). The release workflow checks that
     * before it publishes.
     */
    public const VERSION = '2.0.0';

    /** Example IP. Pending approval; keep this as the single code constant. */
    public const EXAMPLE_IP = '54.91.86.70';

    public const EXAMPLE_ASN = 'AS14618';
    public const EXAMPLE_LATITUDE = -34.93129;
    public const EXAMPLE_LONGITUDE = 138.59669;
    public const EXAMPLE_CIDR = '8.0.0.0/8';
    public const EXAMPLE_TIME_ZONE = 'Australia/Sydney';
    public const EXAMPLE_EMAIL = 'support@bigdatacloud.com';
    public const EXAMPLE_PHONE = '201+867-5309';
    public const EXAMPLE_COUNTRY_CODE = 'us';

    public readonly IpGeolocationApi $ipGeolocation;
    public readonly NetworkEngineeringApi $networkEngineering;
    public readonly VerificationApi $verification;
    public readonly ReverseGeocodingApi $reverseGeocoding;

    private readonly HttpClient $http;

    /**
     * @param callable(int): void|null $sleeper Delay hook used by retries. Null sleeps for real.
     */
    public function __construct(
        string $apiKey,
        int $timeoutSeconds = 30,
        ?string $baseUrl = null,
        int $maxRetries = 2,
        ?Transport $transport = null,
        ?callable $sleeper = null,
    ) {
        if (trim($apiKey) === '') {
            throw BigDataCloudException::configuration('The API key must not be empty.');
        }
        if ($timeoutSeconds < 1) {
            throw BigDataCloudException::configuration('Timeout must be at least 1 second.');
        }
        if ($maxRetries < 0) {
            throw BigDataCloudException::configuration('maxRetries must be zero or greater.');
        }

        $resolvedBase = rtrim($baseUrl ?? HttpClient::DEFAULT_BASE_URL, '/');
        $scheme = parse_url($resolvedBase, PHP_URL_SCHEME);
        if ($scheme !== 'https' && $scheme !== 'http') {
            throw BigDataCloudException::configuration('The base URL must use http or https.');
        }

        $this->http = new HttpClient(
            trim($apiKey),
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
        $key = getenv('BIGDATACLOUD_API_KEY');
        if (!is_string($key) || trim($key) === '') {
            throw BigDataCloudException::configuration('BIGDATACLOUD_API_KEY is not set.');
        }

        return new self($key, $timeoutSeconds, $baseUrl, $maxRetries, $transport, $sleeper);
    }

    /**
     * Low-level GET for a path under /data/ that the typed methods do not wrap yet.
     * Returns the decoded JSON. Unknown shapes are left as arrays.
     *
     * @param array<string, string|int|float|bool|null> $params
     * @return array<string, mixed>|list<mixed>
     */
    public function request(string $path, array $params = []): array
    {
        return $this->http->get($path, (new Query())->raw($params)->all());
    }
}
