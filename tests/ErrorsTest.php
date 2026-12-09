<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\BigDataCloudException;
use BigDataCloud\ErrorKind;
use BigDataCloud\TransportResponse;
use PHPUnit\Framework\TestCase;

final class ErrorsTest extends TestCase
{
    public function test403MonthlyLimitReachedIsQuota(): void
    {
        $error = $this->failWith(403, 'The maximum allowed amount of Monthly API requests has been Reached');
        self::assertSame(ErrorKind::QuotaExceeded, $error->kind);
        self::assertSame(403, $error->statusCode);
        self::assertSame(403, $error->getCode());
        self::assertSame('/data/ip-geolocation', $error->endpoint);
    }

    public function test403GenericSentenceIsInvalidKey(): void
    {
        $error = $this->failWith(403, 'access denied or your quota limit has been exceeded');
        self::assertSame(ErrorKind::InvalidKey, $error->kind);
        self::assertSame(403, $error->getCode());
        self::assertSame('access denied or your quota limit has been exceeded', $error->apiDescription);
    }

    public function test403QuotaWordAloneIsAccessDenied(): void
    {
        $error = $this->failWith(403, 'monthly quota exceeded');
        self::assertSame(ErrorKind::AccessDenied, $error->kind);
    }

    public function test403KeyPhraseIsAccessDenied(): void
    {
        $error = $this->failWith(403, 'the api key is invalid');
        self::assertSame(ErrorKind::AccessDenied, $error->kind);
    }

    public function test403AccessDeniedAlone(): void
    {
        $error = $this->failWith(403, 'Access Denied');
        self::assertSame(ErrorKind::AccessDenied, $error->kind);
    }

    public function test403UnrecognisedDescriptionIsAccessDenied(): void
    {
        $error = $this->failWith(403, 'nope');
        self::assertSame(ErrorKind::AccessDenied, $error->kind);
    }

    public function test401IsInvalidRequest(): void
    {
        $error = $this->failWith(401, 'no such status');
        self::assertSame(ErrorKind::InvalidRequest, $error->kind);
        self::assertSame(401, $error->statusCode);
        self::assertSame(401, $error->getCode());
    }

    public function test404And400And405(): void
    {
        self::assertSame(ErrorKind::NotFound, $this->failWith(404, 'no valid entry')->kind);
        self::assertSame(ErrorKind::InvalidRequest, $this->failWith(400, 'bad request')->kind);
        self::assertSame(ErrorKind::InvalidRequest, $this->failWith(405, 'The requested IP address is not valid')->kind);
    }

    public function testKeyIsRedactedFromTheException(): void
    {
        $secret = 'super-secret-key-value';
        $transport = new ArrayTransport([
            new TransportResponse(403, json_encode([
                'status' => 403,
                'description' => 'invalid api key ' . $secret,
            ], JSON_THROW_ON_ERROR)),
        ]);
        $client = new BigDataCloudClient($secret, 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected an error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::AccessDenied, $e->kind);
            self::assertSame(403, $e->getCode());
            self::assertStringNotContainsString($secret, $e->getMessage());
            self::assertStringNotContainsString($secret, $e->responseBody);
            self::assertStringNotContainsString($secret, (string) $e->apiDescription);
            self::assertStringContainsString('[redacted]', (string) $e->apiDescription);
            self::assertStringNotContainsString('supe', (string) $e->apiDescription);
            self::assertStringNotContainsString($secret, $e->getTraceAsString());
            $trace = $e->getTraceAsString();
            foreach ($e->getTrace() as $frame) {
                $trace .= ' ' . print_r($frame['args'] ?? [], true);
            }
            self::assertStringNotContainsString($secret, $trace);
            self::assertStringNotContainsString($secret, $transport->requests[0]['url']);
            self::assertCount(1, $transport->requests, '403 must not be retried');
        }
    }

    public function test500RetriesThenSucceeds(): void
    {
        $sleeps = [];
        $body = (string) file_get_contents(__DIR__ . '/fixtures/user-risk.json');
        $transport = new ArrayTransport([
            new TransportResponse(502, '{"status":502}'),
            new TransportResponse(503, '{"status":503}'),
            new TransportResponse(200, $body),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds) use (&$sleeps): void {
            $sleeps[] = $microseconds;
        });
        $risk = $client->ipGeolocation->getUserRisk();
        self::assertNotNull($risk->risk);
        self::assertCount(3, $transport->requests);
        self::assertCount(2, $sleeps);
        self::assertGreaterThanOrEqual(200_000, $sleeps[0]);
        self::assertLessThanOrEqual(300_000, $sleeps[0]);
        self::assertGreaterThanOrEqual(400_000, $sleeps[1]);
        self::assertLessThanOrEqual(500_000, $sleeps[1]);
    }

    public function test500ExhaustedIsServer(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(500, '{"status":500,"description":"try again"}'),
            new TransportResponse(500, '{"status":500,"description":"try again"}'),
            new TransportResponse(500, '{"status":500,"description":"try again"}'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected a server error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Server, $e->kind);
            self::assertSame(500, $e->statusCode);
            self::assertCount(3, $transport->requests);
        }
    }

    public function testClientErrorsAreNotRetried(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(400, '{"status":400,"description":"bad"}'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected an invalid request');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::InvalidRequest, $e->kind);
            self::assertCount(1, $transport->requests);
        }
    }

    public function testNetworkFailureRetries(): void
    {
        $transport = new ArrayTransport([
            TransportResponse::network('connection reset'),
            TransportResponse::network('connection reset'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 1, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected a network error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Network, $e->kind);
            self::assertStringNotContainsString('test-key', $e->getMessage());
            self::assertStringContainsString('connection reset', $e->getMessage());
            self::assertCount(2, $transport->requests);
        }
    }

    public function testDefaultRetryCountIsThreeAttempts(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(500, '{"status":500}'),
            new TransportResponse(500, '{"status":500}'),
            new TransportResponse(500, '{"status":500}'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', transport: $transport, sleeper: static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected a server error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Server, $e->kind);
            self::assertCount(3, $transport->requests);
        }
    }

    public function testOther5xxStatusesAreRetried(): void
    {
        foreach ([501, 520] as $status) {
            $transport = new ArrayTransport([
                new TransportResponse($status, '{"status":' . $status . '}'),
                new TransportResponse($status, '{"status":' . $status . '}'),
                new TransportResponse($status, '{"status":' . $status . '}'),
            ]);
            $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
            });
            try {
                $client->ipGeolocation->get();
                self::fail('expected a server error for ' . $status);
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Server, $e->kind, (string) $status);
                self::assertCount(3, $transport->requests, (string) $status);
            }
        }
    }

    public function test429IsNotRetried(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(429, '{"status":429,"description":"slow down"}'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected an invalid request');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::InvalidRequest, $e->kind);
            self::assertSame(429, $e->getCode());
            self::assertCount(1, $transport->requests);
        }
    }

    public function testRedirectIsAServerErrorAndIsNotRetried(): void
    {
        $transport = new ArrayTransport([
            new TransportResponse(302, ''),
            new TransportResponse(200, '{"ok":true}'),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 2, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
            self::fail('expected a redirect error');
        } catch (BigDataCloudException $e) {
            self::assertSame(ErrorKind::Server, $e->kind);
            self::assertStringContainsString('unexpected redirect', $e->getMessage());
            self::assertCount(1, $transport->requests);
        }
    }

    public function testUndecodableSuccessBodiesAreServerErrors(): void
    {
        foreach (['', 'null', 'not-json', '[1,2]'] as $body) {
            $transport = new ArrayTransport([new TransportResponse(200, $body)]);
            $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 0, $transport, static function (int $microseconds): void {
            });
            try {
                $client->ipGeolocation->get();
                self::fail('expected a server error for ' . $body);
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Server, $e->kind, $body);
                self::assertStringContainsString('Could not decode', $e->getMessage(), $body);
            }
        }
    }

    private function failWith(int $status, string $description): BigDataCloudException
    {
        $transport = new ArrayTransport([
            new TransportResponse($status, json_encode([
                'status' => $status,
                'description' => $description,
            ], JSON_THROW_ON_ERROR)),
        ]);
        $client = new BigDataCloudClient('test-key', 30, 'http://127.0.0.1', 0, $transport, static function (int $microseconds): void {
        });
        try {
            $client->ipGeolocation->get();
        } catch (BigDataCloudException $e) {
            self::assertStringNotContainsString('test-key', $e->getMessage());

            return $e;
        }
        self::fail('expected an error');
    }
}
