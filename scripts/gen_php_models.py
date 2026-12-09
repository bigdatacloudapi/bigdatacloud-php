#!/usr/bin/env python3
"""Generate src/Models from endpoints.json. JsonModel.php is hand-written and is left in place.

    python3 scripts/gen_php_models.py
"""
import json
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
MANIFEST = os.path.join(ROOT, 'endpoints.json')
OUT_DIR = os.path.join(ROOT, 'src', 'Models')

ROOT_CLASS = {
    'asn-info': 'AsnInfo',
    'country-by-ip': 'CountryByIpResponse',
    'country-info': 'CountryInfo',
    'hazard-report': 'HazardReport',
    'ip-geolocation': 'IpGeolocationResponse',
    'ip-geolocation-full': 'IpGeolocationFullResponse',
    'ip-geolocation-with-confidence': 'IpGeolocationWithConfidenceAreaResponse',
    'network-by-ip': 'NetworkByIpResponse',
    'timezone-by-ip': 'TimeZone',
    'timezone-info': 'TimeZone',
    'user-agent-info': 'UserAgentResponse',
    'user-risk': 'UserRisk',
    'asn-info-full': 'AsnInfoFullResponse',
    'asn-info-receiving-from': 'AsnReceivingFromResponse',
    'asn-info-transit-to': 'AsnTransitToResponse',
    'asn-rank-list': 'AsnRankListResponse',
    'prefixes-list': 'PrefixesListResponse',
    'address-space-stats-ipv4': 'AddressSpaceStatsIpv4Response',
    'network-by-cidr': 'NetworkByCidrResponse',
    'tor-exit-nodes-list': 'TorExitNodesResponse',
    'email-verify': 'EmailVerificationResponse',
    'phone-number-validate': 'PhoneValidationResponse',
    'phone-number-validate-by-ip': 'PhoneValidationResponse',
    'reverse-geocode': 'ReverseGeocodeResponse',
    'reverse-geocode-with-timezone': 'ReverseGeocodeWithTimezoneResponse',
    'timezone-by-location': 'TimeZone',
}

NESTED = {
    'isoAdminLanguages': 'IsoAdminLanguage',
    'currency': 'Currency',
    'wbRegion': 'WBClassification',
    'wbIncomeLevel': 'WBClassification',
    'country': 'CountryInfo',
    'fips': 'FipsCode',
    'timeZone': 'TimeZone',
    'administrative': 'LocalityArea',
    'informative': 'LocalityArea',
    'localityInfo': 'LocalityInfo',
    'location': 'Location',
    'confidenceArea': 'GeoPoint',
    'hazardReport': 'HazardReport',
    'viaCarriers': 'AsnSummary',
    'receivingFrom': 'AsnSummary',
    'transitTo': 'AsnSummary',
    'asns': 'AsnSummary',
    'prefixes': 'BgpPrefix',
    'distribution': 'AddressSpaceDistribution',
    'rirs': 'AddressSpaceRir',
    'networks': 'CidrNetwork',
    'subnets': 'Subnet',
    'nodes': 'TorExitNode',
    'carriers': 'AsnSummary',
}

DOCS = {
    'AsnInfo': 'ASN record returned by asn-info. Carrier lists that use the same fields reuse this class.',
    'CountryInfo': 'Country record. Also nested under geolocation, phone validation, and country-by-ip.',
    'CountryByIpResponse': 'Response for country-by-ip, including the nested country record.',
    'HazardReport': 'Hazard report. isAnycast is a nullable boolean because the field may be absent.',
    'TimeZone': 'Time zone record shared by the time-zone endpoints and by geolocation responses.',
    'GeoPoint': 'One latitude and longitude pair. Used for confidence-area rings.',
    'AsnSummary': 'Short ASN summary used for peers, transit, via-carriers, and rank-list rows.',
    'UserRisk': 'Risk band for an IP address. Unknown future values stay on extra and raw.',
    'IpGeolocationResponse': 'Response for ip-geolocation.',
    'IpGeolocationFullResponse': 'Response for ip-geolocation-full, including confidence area and hazard report.',
    'IpGeolocationWithConfidenceAreaResponse': 'Response for ip-geolocation-with-confidence.',
    'NetworkByIpResponse': 'Response for network-by-ip. totalAddresses is a decimal string.',
    'UserAgentResponse': 'Response for user-agent-info.',
    'AsnInfoFullResponse': 'Response for asn-info-full.',
    'AsnReceivingFromResponse': 'One page of asn-info-receiving-from.',
    'AsnTransitToResponse': 'One page of asn-info-transit-to.',
    'AsnRankListResponse': 'One page of asn-rank-list.',
    'PrefixesListResponse': 'One page of prefixes-list.',
    'AddressSpaceStatsIpv4Response': 'Response for address-space-stats-ipv4. totalAddresses is a decimal string.',
    'NetworkByCidrResponse': 'Response for network-by-cidr.',
    'TorExitNodesResponse': 'One page of tor-exit-nodes-list.',
    'EmailVerificationResponse': 'Response for email-verify.',
    'PhoneValidationResponse': 'Response for phone-number-validate and phone-number-validate-by-ip.',
    'ReverseGeocodeResponse': 'Response for reverse-geocode.',
    'ReverseGeocodeWithTimezoneResponse': 'Response for reverse-geocode-with-timezone.',
    'Currency': 'ISO 4217 currency nested on a country record.',
    'WBClassification': 'World Bank region or income level.',
    'IsoAdminLanguage': 'One ISO 3166-1 administrative language.',
    'FipsCode': 'FIPS codes nested on a location.',
    'LocalityArea': 'One administrative or informative locality level.',
    'LocalityInfo': 'Administrative and informative locality levels.',
    'Location': 'Location nested on an IP geolocation response.',
    'Network': 'Network registration nested on an IP geolocation response. totalAddresses is a decimal string.',
    'NetworkDetail': 'Network registration inside network-by-cidr, including subnet rows. totalAddresses is a decimal string.',
    'BgpPrefix': 'One announced prefix.',
    'Subnet': 'One subnet row inside a CIDR network.',
    'CidrNetwork': 'One node in a network-by-cidr tree. totalAddresses, totalAnnounced, and size are decimal strings.',
    'TorExitNode': 'One Tor exit node.',
    'AddressSpaceDistribution': 'One row of the IPv4 address-space distribution. totalAddresses is a decimal string.',
    'AddressSpaceRir': 'One regional registry inside an address-space distribution row. totalAddresses is a decimal string.',
}


def base_type(raw):
    text = raw.strip().lower()
    for name in ('string', 'integer', 'number', 'boolean', 'object', 'array'):
        if text.startswith(name) or (name == 'integer' and text.startswith('int')):
            return name
    if text.startswith('int'):
        return 'integer'
    if text.startswith('float'):
        return 'number'
    if text.startswith('bool'):
        return 'boolean'
    sys.exit('unknown type: ' + raw)


def signature(fields):
    parts = []
    for field in fields:
        kind = base_type(field['type'])
        child = signature(field['fields']) if field.get('fields') else None
        parts.append((field['name'], kind, child))
    return tuple(parts)


def leaf(path):
    if path.startswith('ROOT:'):
        return None
    name = path.split('.')[-1]
    return name[:-2] if name.endswith('[]') else name


def choose(paths):
    if paths and all(leaf(path) == 'network' for path in paths):
        if any(path.startswith('network-by-cidr.') for path in paths):
            return 'NetworkDetail'
        return 'Network'
    roots = [path[5:] for path in paths if path.startswith('ROOT:')]
    if roots:
        names = [ROOT_CLASS[item] for item in roots]
        if len(set(names)) != 1:
            sys.exit('root class conflict for %s -> %s' % (paths, names))
        return names[0]
    mapped = []
    for path in paths:
        name = leaf(path)
        if name not in NESTED:
            return None
        mapped.append(NESTED[name])
    if len(set(mapped)) != 1:
        return None
    return mapped[0]


def pascal(text):
    parts = re.findall(r'[A-Za-z0-9]+', text)
    return ''.join(part[:1].upper() + part[1:] for part in parts) or 'Record'


def php_string(text):
    return "'" + text.replace('\\', '\\\\').replace("'", "\\'") + "'"


def main():
    manifest = json.load(open(MANIFEST, encoding='utf-8'))
    structures = {}

    def walk(fields, path, is_root=False):
        label = ('ROOT:' + path) if is_root else path
        structures.setdefault(signature(fields), []).append(label)
        for field in fields:
            if field.get('fields'):
                suffix = field['name'] + ('[]' if base_type(field['type']) == 'array' else '')
                child = suffix if path == '' else path + '.' + suffix
                walk(field['fields'], child, False)

    for endpoint in manifest['restEndpoints']:
        walk(endpoint['responseFields'], endpoint['id'], True)

    assigned = {}
    used = {}
    for sig, paths in structures.items():
        name = choose(paths)
        if name is None:
            name = pascal(leaf(paths[0]) or paths[0]) + 'Record'
            print('FALLBACK', name, paths, file=sys.stderr)
        if name in used:
            sys.exit('class name %s used twice: %s and %s' % (name, used[name], paths))
        used[name] = paths
        assigned[sig] = name

    for endpoint in manifest['restEndpoints']:
        got = assigned[signature(endpoint['responseFields'])]
        expect = ROOT_CLASS[endpoint['id']]
        if got != expect:
            sys.exit('%s named %s, expected %s' % (endpoint['id'], got, expect))

    kept = {'JsonModel.php'}
    for name in list(os.listdir(OUT_DIR)):
        if name.endswith('.php') and name not in kept:
            os.remove(os.path.join(OUT_DIR, name))

    def class_of(sig):
        return assigned[sig]

    written = []
    for sig, paths in structures.items():
        cls = assigned[sig]
        fields = fields_for(sig, manifest)
        written.append(write_class(cls, fields, class_of, paths))

    print('wrote %d model classes' % len(written))
    for cls in sorted(used):
        print(' ', cls, '<-', ', '.join(used[cls][:4]))


def fields_for(sig, manifest):
    """Recover the original field dicts for a signature from the first matching object."""
    found = {}

    def walk(fields):
        if signature(fields) == sig and 'hit' not in found:
            found['hit'] = fields
        for field in fields:
            if field.get('fields'):
                walk(field['fields'])

    for endpoint in manifest['restEndpoints']:
        walk(endpoint['responseFields'])
        if 'hit' in found:
            return found['hit']
    sys.exit('could not recover fields')


def write_class(cls, fields, class_of, paths):
    props = []
    keys = []
    assigns = []
    for field in fields:
        name = field['name']
        kind = base_type(field['type'])
        keys.append(name)
        expr, php_type, doc = expression(field, kind, class_of, decimal_count(cls, name))
        if doc:
            props.append('        /** @var %s */\n        public readonly %s $%s = null,' % (doc, php_type, name))
        else:
            default = 'null'
            props.append('        public readonly %s $%s = %s,' % (php_type, name, default))
        assigns.append('            %s: %s,' % (name, expr))

    props.append('        /** @var array<string, mixed> Full JSON object this model was decoded from. */')
    props.append('        public readonly array $raw = [],')
    props.append('        /** @var array<string, mixed> Keys this model does not recognise. */')
    props.append('        public readonly array $extra = [],')
    assigns.append('            raw: $data,')
    assigns.append('            extra: $extra,')

    key_lines = ',\n'.join('            ' + php_string(key) for key in keys)
    doc = DOCS.get(cls, 'Decoded fields for %s.' % cls)
    where = ', '.join(paths[:3])
    contents = '''<?php

declare(strict_types=1);

namespace BigDataCloud\\Models;

/**
 * %s
 *
 * Generated from endpoints.json (%s). Regenerate with scripts/gen_php_models.py.
 */
class %s extends JsonModel
{
    public function __construct(
%s
    ) {}

    public static function fromArray(array $data): static
    {
        [$known, $extra] = self::split($data, [
%s,
        ]);

        return new static(
%s
        );
    }

    public function getRaw(): array
    {
        return $this->raw;
    }
}
''' % (doc, where, cls, '\n'.join(props), key_lines, '\n'.join(assigns))

    path = os.path.join(OUT_DIR, cls + '.php')
    with open(path, 'w', encoding='utf-8', newline='\n') as handle:
        handle.write(contents)
    return path


def decimal_count(cls, name):
    """Counts that can exceed 64 bits on IPv6. totalAddresses is one everywhere it appears."""
    if name == 'totalAddresses':
        return True
    return cls == 'CidrNetwork' and name in ('totalAnnounced', 'size')


def expression(field, kind, class_of, decimal=False):
    name = field['name']
    access = "$known[%s]" % php_string(name)
    if decimal:
        return 'self::asDecimal(%s)' % access, '?string', None
    if kind == 'string':
        return 'self::asString(%s)' % access, '?string', None
    if kind == 'integer':
        return 'self::asInt(%s)' % access, '?int', None
    if kind == 'number':
        return 'self::asFloat(%s)' % access, '?float', None
    if kind == 'boolean':
        return 'self::asBool(%s)' % access, '?bool', None
    if kind == 'object':
        cls = class_of(signature(field['fields']))
        return '%s::fromNullable(self::objectArray(%s))' % (cls, access), '?' + cls, None
    if kind == 'array' and field.get('fields'):
        cls = class_of(signature(field['fields']))
        expr = 'self::decodeList(%s, %s::fromArray(...))' % (access, cls)
        return expr, '?array', 'list<%s>|null' % cls
    expr = 'self::listArray(%s)' % access
    return expr, '?array', 'list<mixed>|null Opaque list kept as decoded JSON.'


if __name__ == '__main__':
    main()
