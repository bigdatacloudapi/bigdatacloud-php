<?php

declare(strict_types=1);

namespace BigDataCloud;

use RuntimeException;

/**
 * Every failure raised by the client. Catch this and read {@see $kind}.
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
        parent::__construct($message);
    }

    public static function http(int $status, string $body, string $endpoint, string $apiKey): self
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

    public static function network(string $endpoint, string $detail, string $apiKey): self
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
     * Quota is checked before the key. A description that mentions both a quota
     * and "access denied" is the quota case; the docs use one status for both.
     */
    public static function kindForStatus(int $status, ?string $description): ErrorKind
    {
        if ($status === 403) {
            return self::kindFor403($description);
        }
        if ($status === 404) {
            return ErrorKind::NotFound;
        }
        if ($status === 401) {
            return ErrorKind::AccessDenied;
        }
        if ($status >= 400 && $status < 500) {
            return ErrorKind::InvalidRequest;
        }

        return ErrorKind::Server;
    }

    public static function kindFor403(?string $description): ErrorKind
    {
        $text = strtolower($description ?? '');
        if (preg_match('/quota|limit|exceed/', $text) === 1) {
            return ErrorKind::QuotaExceeded;
        }
        if (preg_match('/key|unauthori|access denied/', $text) === 1) {
            return ErrorKind::InvalidKey;
        }

        return ErrorKind::AccessDenied;
    }

    private static function description(string $body): ?string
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
     * Keep at most the first four characters of the key. Shorter keys are masked entirely.
     */
    public static function redact(?string $text, string $apiKey): ?string
    {
        if ($text === null || $apiKey === '' || !str_contains($text, $apiKey)) {
            return $text;
        }
        $replacement = strlen($apiKey) <= 4
            ? str_repeat('*', strlen($apiKey))
            : substr($apiKey, 0, 4) . '…';

        return str_replace($apiKey, $replacement, $text);
    }
}
