# Changelog

All notable changes to the `bigdatacloudapi/bigdatacloud` PHP SDK will be documented here.

This project follows [Semantic Versioning](https://semver.org/).

---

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
