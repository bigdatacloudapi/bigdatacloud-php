# Changelog

All notable changes to the `bigdatacloudapi/bigdatacloud` PHP SDK are documented here.

This project follows [Semantic Versioning](https://semver.org/). Packagist reads the git tag. The runtime version string lives only in `BigDataCloudClient::VERSION`.

## [2.0.0] - 2026-12-08

### Added

- `networkEngineering->getAddressSpaceStatsIpv4()` for `/data/address-space-stats-ipv4`.
- Optional parameters that the public API already accepts: `utcReference`, `peersCap`, `sort`, `order`, `bogonsOnly`, `depthLimit`, `subnetsBatchSize`, `subnetsOffset`, and `localityLanguage` on every endpoint that documents it.
- Nullable response models for every documented field, including `hazardReport.isAnycast`.
- `raw` and `extra` on every model, plus `getRaw()`, so a field the SDK does not know yet is still readable. A missing boolean or number stays `null`.
- Typed errors. `BigDataCloudException::$kind` is one of `Configuration`, `InvalidKey`, `QuotaExceeded`, `AccessDenied`, `NotFound`, `InvalidRequest`, `Server`, or `Network`.
- Retries for network failures and any HTTP 5xx, with exponential back-off and jitter. `maxRetries` defaults to 2, which is 3 attempts in total.
- A custom `Transport`, so tests can replace cURL.
- Mocked tests for all 26 endpoints, plus live tests that run only when `BIGDATACLOUD_API_KEY` is set.
- GitHub Actions CI, Dependabot, and a release workflow gated by the `release` environment.
- `BigDataCloudClient::EXAMPLE_IP` (`54.91.86.70`) and the other documented example values, in one place. The example phone is `+61491570006` with country code `au`.

### Changed

- The API key is sent in the `x-bdc-key` header. It is read from `BIGDATACLOUD_API_KEY` by `fromEnvironment()`.
- `totalAddresses`, and `totalAnnounced` and `size` on a CIDR network, are decimal strings. A count above 64 bits stays exact instead of becoming 0.
- HTTP 403 is `QuotaExceeded` only when the description contains both "monthly" and "reached". The generic "access denied or your quota limit has been exceeded" sentence is `InvalidKey`. Every other 403 is `AccessDenied`.
- HTTP 401 is `InvalidRequest`. This API does not send 401.
- `BigDataCloudException::getCode()` is the HTTP status, the same number as `statusCode`.
- The cURL transport keeps one handle and reuses the connection.
- User-Agent is `bigdatacloud-php/<version> (PHP <runtime>)`, and the version is `BigDataCloudClient::VERSION`.
- Optional parameters are omitted unless the caller sets them. The server applies its defaults (for example `localityLanguage=en`).
- `getReceivingFrom` and `getTransitTo` send `batchSize` 10 and `offset` 0 when the caller does not choose another value. The previous default batch size was 25.
- `getAsnRankList`, `getBgpPrefixes`, and `getTorExitNodes` no longer send a client-side batch size. The previous defaults were 15, 25, and 25. The server default is 10.
- `getCountryByIp()` returns `CountryByIpResponse`. The country record is `$response->country`.
- `getNetworksByCidr()` returns `NetworkByCidrResponse` instead of an untyped array.
- `getReceivingFrom()` returns `AsnReceivingFromResponse`. `getTransitTo()` returns `AsnTransitToResponse`.
- `getBgpPrefixes()` takes optional arguments and sends `isv4` only when `$ipv4` is set. The wire name remains `isv4`.
- `validatePhoneByIp()` takes an optional IP. Omit it only when the caller address is the one you mean. On a server, that is the server.
- `getNetworkByIp()` takes an optional IP.
- Configuration failures, including a missing `BIGDATACLOUD_API_KEY`, throw `BigDataCloudException` with kind `Configuration`. That class extends `RuntimeException`. An empty key used to throw `InvalidArgumentException`.
- Minimum PHP version is 8.3.
- Full carrier records use `AsnInfo`. Short peer, via-carrier, and rank rows use `AsnSummary`. Locality levels use `LocalityArea`.

### Breaking

- `getAsnInfo()` returns `AsnInfo` instead of `AsnInfoResponse`. `getTimezoneByIp()`, `getTimezoneByIanaId()`, and `getTimezoneByLocation()` return `TimeZone` instead of `TimezoneResponse`.
- Removed classes: `AdministrativeArea`, `AsnInfoResponse`, `AsnPeer`, `Carrier`, and `TimezoneResponse`.
- Removed properties: `Currency::$isoName`; `EmailVerificationResponse::$isValidForReceiving`; `Location::$countryCode`, `$countryName`, `$isEuropeanUnion`, `$locality`, and `$principalSubdivisionCode`; `Network::$asn`; `ReverseGeocode*::$isEuropeanUnion`; `UserAgentResponse::$userAgentRaw`.
- Every model property is now nullable.
- `HttpClient::VERSION` was removed.
- The `HttpClient` constructor now takes `$apiKey` first.
- The `BigDataCloudException` constructor now takes `ErrorKind` as its second parameter.
- Removed `BigDataCloudClient::request()`. The package covers exactly the 26 public endpoints.
- Minimum PHP version is 8.3. PHP 8.2 is no longer supported.

### Deprecated

- No method aliases. The existing public method names already matched the canonical names (`get`, `getFull`, `getWithConfidenceArea`, `getAsnInfoFull`, and the rest). Parameter names that differ from the wire name are unchanged, so existing named arguments such as `$phoneNumber` and `$ipv4` still work. The wire names are `number` and `isv4`.

### Removed

- `getAllCountries()`. It called an endpoint that is not part of the public API. There is no replacement alias.
- `isKnownAsDatacenter`, `isKnownAsBot`, and `isBlacklistedAaTools`. They are not in the public hazard report. If a response ever contains them, they remain on `extra` and `raw`.
- `securityThreat` and `userRisk` from `HazardReport`. `securityThreat` is a field of `getFull()`, not of the hazard report.

### Security

- The API key is no longer placed in the query string, and exception text replaces the key with `[redacted]`. No prefix of the key is kept.

## [1.0.0] - 2026-04-11

### Initial Release

- Full typed client with 4 API groups: IP Geolocation, Reverse Geocoding, Verification, Network Engineering
- All 13 IP Geolocation endpoints covered
- All 3 Reverse Geocoding endpoints covered
- All 3 Verification endpoints covered (phone + email)
- All 7 Network Engineering endpoints covered
- `ConfidenceAreaHelper::splitIntoPolygons()` for multi-polygon confidence areas
- `BigDataCloudClient::fromEnvironment()` factory reading `BIGDATACLOUD_API_KEY`
- `validatePhone()` and `validatePhoneByIp()` require explicit country/IP — never silently uses server IP
- PHP 8.1+ readonly properties, named arguments, strict types throughout
- Zero external dependencies — ext-curl + ext-json only
- Compatible with PHP 8.1, 8.2, 8.3, 8.4, 8.5
- 4 sample scripts verified against live API
