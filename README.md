# BigDataCloud PHP SDK

Official PHP client for the [BigDataCloud](https://www.bigdatacloud.com) keyed APIs: IP geolocation, network engineering, phone and email verification, and reverse geocoding.

[![Packagist](https://img.shields.io/packagist/v/bigdatacloudapi/bigdatacloud)](https://packagist.org/packages/bigdatacloudapi/bigdatacloud)
[![CI](https://github.com/bigdatacloudapi/bigdatacloud-php/actions/workflows/ci.yml/badge.svg)](https://github.com/bigdatacloudapi/bigdatacloud-php/actions/workflows/ci.yml)
[![Licence: MIT](https://img.shields.io/badge/licence-MIT-blue.svg)](LICENSE)

Zero runtime dependencies beyond `ext-curl` and `ext-json`.

## Get an API key

Create a free account at [bigdatacloud.com/signup](https://www.bigdatacloud.com/signup). If you already have one, sign in at [bigdatacloud.com/login](https://www.bigdatacloud.com/login) and copy the key from your account dashboard.

## Install

```bash
composer require bigdatacloudapi/bigdatacloud
```

PHP 8.3 or newer, on a 64-bit build. A 32-bit build cannot hold every integer count exactly.

## Migrating from `bigdatacloudapi/php-api-client`

Most existing PHP applications use the legacy package `bigdatacloudapi/php-api-client` (`BigDataCloud\Api\Client`, with calls such as `getIpGeolocationFull(['ip' => ...])`). This package replaces it. Remove the legacy package first. Both use the `BigDataCloud` namespace, so they cannot be installed together.

```bash
composer remove bigdatacloudapi/php-api-client
composer require bigdatacloudapi/bigdatacloud
```

```php
use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$geo = $client->ipGeolocation->getFull(BigDataCloudClient::EXAMPLE_IP);
```

The legacy client took a parameter array and returned an untyped array. This client takes arguments and returns a typed model. The API key is sent in the `x-bdc-key` header.

## Quick-start

The example address is `54.91.86.70` (`BigDataCloudClient::EXAMPLE_IP`).

```php
use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$geo = $client->ipGeolocation->get('54.91.86.70');
echo $geo->country?->name, ' ', $geo->location?->city, PHP_EOL;
```

The key is read from the environment variable `BIGDATACLOUD_API_KEY`.

## Authentication

Pass the key to the constructor, or set `BIGDATACLOUD_API_KEY` and call `BigDataCloudClient::fromEnvironment()`. Every request sends it in the `x-bdc-key` header. The client never puts the key in the query string.

```bash
export BIGDATACLOUD_API_KEY=your-key-here
```

```php
$client = new BigDataCloudClient(
    apiKey: 'your-key-here',
    timeoutSeconds: 30,
    baseUrl: 'https://api-bdc.net',
    maxRetries: 2,
);
```

The keyed API is for server-side code. Do not put the key in a browser or a mobile app. For those, use the keyless client libraries on the [SDK page](https://www.bigdatacloud.com/docs/sdks) (JavaScript, React, Vue, React Native, Swift, Kotlin, and Flutter).

`timeoutSeconds` defaults to 30 and covers the whole attempt, including reading the body. `maxRetries` defaults to 2, so each call is attempted 3 times. Retries apply to network failures and any HTTP 5xx. HTTP 429 and every other 4xx response are not retried. The `User-Agent` is `bigdatacloud-php/<version> (PHP <runtime>)`. The base URL must be `https`, or `http` on a loopback host.

## All endpoints

This SDK does not ship a GraphQL client. The REST methods below cover every documented field.

| Group | Method | Endpoint | Docs |
|---|---|---|---|
| ipGeolocation | `getAsnInfo` | `/data/asn-info` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/asn-short-info-api) |
| ipGeolocation | `getCountryByIp` | `/data/country-by-ip` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/country-by-ip-address-api) |
| ipGeolocation | `getCountryInfo` | `/data/country-info` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/country-info-api) |
| ipGeolocation | `getHazardReport` | `/data/hazard-report` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/hazard-report-api) |
| ipGeolocation | `get` | `/data/ip-geolocation` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/ip-address-geolocation-api) |
| ipGeolocation | `getFull` | `/data/ip-geolocation-full` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/ip-address-geolocation-with-confidence-area-and-hazard-report-api) |
| ipGeolocation | `getWithConfidenceArea` | `/data/ip-geolocation-with-confidence` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/ip-address-geolocation-with-confidence-area-api) |
| ipGeolocation | `getNetworkByIp` | `/data/network-by-ip` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/network-by-ip-address-api) |
| ipGeolocation | `getTimezoneByIp` | `/data/timezone-by-ip` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/timezone-by-ip-address-api) |
| ipGeolocation | `getTimezoneByIanaId` | `/data/timezone-info` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/timezone-info-api) |
| ipGeolocation | `parseUserAgent` | `/data/user-agent-info` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/user-agent-parser-api) |
| ipGeolocation | `getUserRisk` | `/data/user-risk` | [docs](https://www.bigdatacloud.com/docs/ip-geolocation/user-risk-api) |
| networkEngineering | `getAsnInfoFull` | `/data/asn-info-full` | [docs](https://www.bigdatacloud.com/docs/network-engineering/asn-info-extended-api) |
| networkEngineering | `getReceivingFrom` | `/data/asn-info-receiving-from` | [docs](https://www.bigdatacloud.com/docs/network-engineering/asn-info-receiving-from) |
| networkEngineering | `getTransitTo` | `/data/asn-info-transit-to` | [docs](https://www.bigdatacloud.com/docs/network-engineering/asn-info-transit-to) |
| networkEngineering | `getAsnRankList` | `/data/asn-rank-list` | [docs](https://www.bigdatacloud.com/docs/network-engineering/asn-rank-list) |
| networkEngineering | `getBgpPrefixes` | `/data/prefixes-list` | [docs](https://www.bigdatacloud.com/docs/network-engineering/bgp-active-prefixes-api) |
| networkEngineering | `getAddressSpaceStatsIpv4` | `/data/address-space-stats-ipv4` | [docs](https://www.bigdatacloud.com/docs/network-engineering/ipv4-address-space-monitoring-api) |
| networkEngineering | `getNetworksByCidr` | `/data/network-by-cidr` | [docs](https://www.bigdatacloud.com/docs/network-engineering/networks-by-cidr-api) |
| networkEngineering | `getTorExitNodes` | `/data/tor-exit-nodes-list` | [docs](https://www.bigdatacloud.com/docs/network-engineering/tor-exit-nodes-geolocated-api) |
| verification | `verifyEmail` | `/data/email-verify` | [docs](https://www.bigdatacloud.com/docs/phone-email-verification/email-verify-api) |
| verification | `validatePhone` | `/data/phone-number-validate` | [docs](https://www.bigdatacloud.com/docs/phone-email-verification/phone-number-validation-api) |
| verification | `validatePhoneByIp` | `/data/phone-number-validate-by-ip` | [docs](https://www.bigdatacloud.com/docs/phone-email-verification/phone-number-validation-by-ip-address-api) |
| reverseGeocoding | `reverseGeocode` | `/data/reverse-geocode` | [docs](https://www.bigdatacloud.com/docs/reverse-geocoding/reverse-geocode-to-city-api) |
| reverseGeocoding | `reverseGeocodeWithTimezone` | `/data/reverse-geocode-with-timezone` | [docs](https://www.bigdatacloud.com/docs/reverse-geocoding/reverse-geocode-with-timezone) |
| reverseGeocoding | `getTimezoneByLocation` | `/data/timezone-by-location` | [docs](https://www.bigdatacloud.com/docs/reverse-geocoding/timezone-by-location-api) |

Omit an optional argument to leave that query parameter off the request. For `getReceivingFrom` and `getTransitTo`, `batchSize` defaults to 10 and `offset` to 0 because those two parameters are required. Latitude must be between -90 and 90, and longitude between -180 and 180. `batchSize` and `peersCap` are rejected locally when they exceed the documented maximum.

Group properties are `$client->ipGeolocation`, `$client->networkEngineering`, `$client->verification`, and `$client->reverseGeocoding`.

## Common recipes

Confidence areas can contain more than one polygon. Split the flat point list before you draw it:

```php
use BigDataCloud\BigDataCloudClient;
use BigDataCloud\ConfidenceAreaHelper;

$client = BigDataCloudClient::fromEnvironment();
$geo = $client->ipGeolocation->getWithConfidenceArea('54.91.86.70');
foreach (ConfidenceAreaHelper::splitIntoPolygons($geo->confidenceArea ?? []) as $i => $ring) {
    echo 'Ring ', $i + 1, ': ', count($ring), " points\n";
}
```

Page through a list by passing `batchSize` and `offset`. The server default page size is 10 when you omit them:

```php
$client = BigDataCloudClient::fromEnvironment();
$page = $client->networkEngineering->getAsnRankList(batchSize: 10, offset: 0);
echo $page->total, ' ASNs', PHP_EOL;
```

Hazard report, including whether the address is anycast:

```php
$client = BigDataCloudClient::fromEnvironment();
$hazard = $client->ipGeolocation->getHazardReport('54.91.86.70');
echo $hazard->isAnycast === null ? 'unknown' : ($hazard->isAnycast ? 'anycast' : 'unicast'), PHP_EOL;
```

Reverse geocode the Adelaide example coordinate:

```php
$client = BigDataCloudClient::fromEnvironment();
$place = $client->reverseGeocoding->reverseGeocode(-34.93129, 138.59669);
echo $place->city, ', ', $place->countryName, PHP_EOL;
```

The example phone is `+61491570006` with country code `au` (`BigDataCloudClient::EXAMPLE_PHONE` and `EXAMPLE_COUNTRY_CODE`).

Samples for every method are in `samples/`. Run them with `BIGDATACLOUD_API_KEY` set:

```bash
php samples/ip_geolocation.php
php samples/network_engineering.php
php samples/verification.php
php samples/reverse_geocoding.php
```

## Errors

| Kind | When |
|---|---|
| `Configuration` | Missing API key, or an argument rejected before the request |
| `QuotaExceeded` | HTTP 403 whose description contains both "monthly" and "reached" |
| `InvalidKey` | HTTP 403 with "access denied or your quota limit has been exceeded" |
| `AccessDenied` | Any other HTTP 403 |
| `NotFound` | HTTP 404 |
| `InvalidRequest` | HTTP 400, 401, 405, 429, and any other 4xx. These are not retried |
| `Server` | An unexpected redirect (any 3xx, not retried), any 5xx after retries, or a 2xx body that is empty, not JSON, or a JSON list |
| `Network` | Connection failure or timeout. The timeout covers the whole attempt, including the body |

```php
use BigDataCloud\BigDataCloudException;

try {
    $geo = $client->ipGeolocation->get('54.91.86.70');
} catch (BigDataCloudException $e) {
    fwrite(STDERR, $e->kind->value . ' ' . $e->statusCode . ' ' . $e->apiDescription . PHP_EOL);
}
```

`$e->endpoint` is the path, `$e->responseBody` is the raw body, and the key is replaced with `[redacted]`. `$e->getCode()` is the HTTP status, the same number as `$e->statusCode`, or 0 when there was no HTTP response.

## Raw and extra fields

Every model keeps the JSON object it was decoded from. Properties you read are nullable: a missing boolean is `null`, not `false`, and a missing number is `null`, not `0`. `totalAddresses`, and `totalAnnounced` and `size` on a CIDR network, are decimal strings, so an IPv6 count above 64 bits stays exact. Keys the model does not know stay on `extra`, including inside nested objects.

```php
$client = BigDataCloudClient::fromEnvironment();
$geo = $client->ipGeolocation->get('54.91.86.70');
$unmodelled = $geo->extra['someNewField'] ?? null;
$full = $geo->getRaw();
```

## Versioning and changelog

Versions follow semantic versioning. The changelog is [CHANGELOG.md](CHANGELOG.md). The string embedded in the client is `BigDataCloudClient::VERSION`. Packagist uses the git tag, so `composer.json` has no `version` field. 2.0.0 removes `getAllCountries()` and changes a few return types. See the changelog before upgrading.

## Contributing

The local release check is `composer validate --strict`. Packagist publishes from a `v*` tag after the GitHub `release` environment is approved. This repository does not publish from a `version` field.

```bash
composer validate --strict
composer install
vendor/bin/phpunit
python3 scripts/sdk_coverage_check.py --manifest endpoints.json --src src --docs README.md --docs CHANGELOG.md --docs samples --docs tests
```

Live tests are skipped unless `BIGDATACLOUD_API_KEY` is set. Regenerate response models, after an `endpoints.json` update, with `python3 scripts/gen_php_models.py`.

## Support and licence

Questions: [support@bigdatacloud.com](mailto:support@bigdatacloud.com).

Documentation: [bigdatacloud.com/docs](https://www.bigdatacloud.com/docs).

Released under the MIT licence. See [LICENSE](LICENSE).
