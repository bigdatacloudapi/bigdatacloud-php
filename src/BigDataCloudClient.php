<?php

declare(strict_types=1);

namespace BigDataCloud;

use BigDataCloud\Api\{IpGeolocationApi, ReverseGeocodingApi, VerificationApi, NetworkEngineeringApi};

/**
 * Official PHP client for BigDataCloud APIs.
 *
 * Create once and reuse across your application.
 *
 * @example
 * // Reads BIGDATACLOUD_API_KEY from environment
 * $client = BigDataCloudClient::fromEnvironment();
 *
 * // Or pass the key directly
 * $client = new BigDataCloudClient('your-api-key');
 *
 * // IP Geolocation
 * $geo = $client->ipGeolocation->get('1.1.1.1');
 * echo $geo->location->city;
 */
class BigDataCloudClient
{
    private const BASE_URL = 'https://api-bdc.net/data/';

    public readonly IpGeolocationApi $ipGeolocation;
    public readonly ReverseGeocodingApi $reverseGeocoding;
    public readonly VerificationApi $verification;
    public readonly NetworkEngineeringApi $networkEngineering;

    public function __construct(string $apiKey, int $timeoutSeconds = 30)
    {
        if (trim($apiKey) === '') {
            throw new \InvalidArgumentException('BigDataCloud API key must not be empty.');
        }

        $http = new HttpClient(self::BASE_URL, $timeoutSeconds);

        $this->ipGeolocation = new IpGeolocationApi($http, $apiKey);
        $this->reverseGeocoding = new ReverseGeocodingApi($http, $apiKey);
        $this->verification = new VerificationApi($http, $apiKey);
        $this->networkEngineering = new NetworkEngineeringApi($http, $apiKey);
    }

    /**
     * Creates a client reading the API key from the BIGDATACLOUD_API_KEY environment variable.
     *
     * @throws \RuntimeException if the environment variable is not set.
     */
    public static function fromEnvironment(): self
    {
        $key = getenv('BIGDATACLOUD_API_KEY');
        if ($key === false || trim($key) === '') {
            throw new \RuntimeException(
                'BIGDATACLOUD_API_KEY environment variable is not set. ' .
                'Set it with: export BIGDATACLOUD_API_KEY=your-key-here'
            );
        }
        return new self($key);
    }
}
