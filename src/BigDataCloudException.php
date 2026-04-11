<?php

declare(strict_types=1);

namespace BigDataCloud;

use RuntimeException;

/**
 * Thrown when the BigDataCloud API returns an error response.
 */
class BigDataCloudException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 0,
        public readonly string $responseBody = '',
    ) {
        parent::__construct($message);
    }
}
