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
        /**
         * The API's own "description" field, when present.
         * BigDataCloud REST errors are shaped {"status":403,"description":"..."} —
         * e.g. "access denied or your quota limit has been exceeded".
         */
        public readonly ?string $apiDescription = null,
    ) {
        parent::__construct($message);
    }
}
