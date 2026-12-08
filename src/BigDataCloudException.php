<?php

declare(strict_types=1);

namespace BigDataCloud;

use RuntimeException;

/**
 * Every failure raised by the client. Catch this and read {@see $kind}.
 *
 * {@see getCode()} is the HTTP status, the same number as {@see $statusCode}.
 * It is 0 when the failure happened before an HTTP response.
 *
 * The API key is never included in the message, the description, or the body.
 */
class BigDataCloudException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ErrorKind $kind,
        public readonly int $statusCode = 0,
        public readonly string $responseBody = '',
        public readonly ?string $apiDescription = null,
        public readonly string $endpoint = '',
    ) {
        parent::__construct($message, $statusCode);
    }

    public static function http(
        int $status,
        string $body,
        string $endpoint,
        #[\SensitiveParameter]
        string $apiKey,
    ): self
    {
        $description = self::description($body);
        $kind = self::kindForStatus($status, $description);
        $safeDescription = self::redact($description, $apiKey);
        $safeBody = self::redact($body, $apiKey);
        $detail = $safeDescription !== null && $safeDescription !== ''
            ? ': ' . $safeDescription
            : '.';

        return new self(
            $kind->value . ": BigDataCloud API error $status on '$endpoint'$detail",
            $kind,
            $status,
            $safeBody,
            $safeDescription,
            $endpoint,
        );
    }

    public static function network(
        string $endpoint,
        string $detail,
        #[\SensitiveParameter]
        string $apiKey,
    ): self
    {
        $safe = self::redact($detail, $apiKey);

        return new self(
            "Network: The request to '$endpoint' failed" . ($safe !== '' ? ': ' . $safe : '.'),
            ErrorKind::Network,
            0,
            '',
            null,
            $endpoint,
        );
    }

    public static function configuration(string $message): self
    {
        return new self('Configuration: ' . $message, ErrorKind::Configuration);
    }

    /**
     * HTTP 401 is not a response this API sends. A 401, 405, or 406 that appears
     * only inside the body's status field is still an HTTP 400 at the wire.
     */
    public static function kindForStatus(int $status, ?string $description): ErrorKind
    {
        if ($status === 403) {
            return self::kindFor403($description);
        }
        if ($status === 404) {
            return ErrorKind::NotFound;
        }
        if ($status >= 400 && $status < 500) {
            return ErrorKind::InvalidRequest;
        }

        return ErrorKind::Server;
    }

    /**
     * A used-up monthly allowance says both "monthly" and "reached".
     * A missing, invalid, blacklisted, or not-entitled key uses the generic
     * "access denied or your quota limit has been exceeded" sentence.
     * The word "quota" on its own is not enough.
     */
    public static function kindFor403(?string $description): ErrorKind
    {
        $text = strtolower($description ?? '');
        if (str_contains($text, 'monthly') && str_contains($text, 'reached')) {
            return ErrorKind::QuotaExceeded;
        }
        if (str_contains($text, 'access denied or your quota limit has been exceeded')) {
            return ErrorKind::InvalidKey;
        }

        return ErrorKind::AccessDenied;
    }

    public static function description(string $body): ?string
    {
        if ($body === '') {
            return null;
        }
        try {
            $parsed = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        if (!is_array($parsed) || array_is_list($parsed)) {
            return null;
        }
        $description = $parsed['description'] ?? null;
        if (!is_string($description) || $description === '') {
            return null;
        }

        return $description;
    }

    /**
     * Replace the key with [redacted]. No prefix of the key is kept.
     */
    public static function redact(
        ?string $text,
        #[\SensitiveParameter]
        string $apiKey,
    ): ?string {
        if ($text === null || $apiKey === '' || !str_contains($text, $apiKey)) {
            return $text;
        }

        return str_replace($apiKey, '[redacted]', $text);
    }
}
