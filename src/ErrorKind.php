<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * Stable classification for {@see BigDataCloudException}.
 */
enum ErrorKind: string
{
    case Configuration = 'Configuration';
    case InvalidKey = 'InvalidKey';
    case QuotaExceeded = 'QuotaExceeded';
    case AccessDenied = 'AccessDenied';
    case NotFound = 'NotFound';
    case InvalidRequest = 'InvalidRequest';
    case Server = 'Server';
    case Network = 'Network';
}
