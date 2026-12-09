<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use BigDataCloud\BigDataCloudClient;
use BigDataCloud\BigDataCloudException;
use BigDataCloud\CurlTransport;
use BigDataCloud\ErrorKind;
use PHPUnit\Framework\TestCase;

final class CurlTransportTest extends TestCase
{
    public function testRedirectDoesNotForwardTheKeyAndIsNotRetried(): void
    {
        $log = tempnam(sys_get_temp_dir(), 'bdc-log-');
        self::assertIsString($log);
        $portA = self::freePort();
        $portB = self::freePort();
        $router = $this->router();
        $serverA = $this->startServer('127.0.0.1', $portA, 'redirect', $log, $portA, $portB, $router);
        $serverB = $this->startServer('localhost', $portB, 'log', $log, $portA, $portB, $router);
        $secret = 'super-secret-key-value';
        try {
            $this->waitFor('127.0.0.1', $portA);
            $this->waitFor('localhost', $portB);
            $client = new BigDataCloudClient($secret, 5, 'http://127.0.0.1:' . $portA, 2, new CurlTransport());
            try {
                $client->ipGeolocation->get();
                self::fail('expected a redirect error');
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Server, $e->kind);
                self::assertStringContainsString('unexpected redirect', $e->getMessage());
                self::assertStringNotContainsString($secret, $e->getMessage());
            }
            $text = (string) file_get_contents($log);
            self::assertSame(1, substr_count($text, "A\n"));
            self::assertStringNotContainsString($secret, $text);
            self::assertDoesNotMatchRegularExpression('/^B\t/m', $text);
        } finally {
            $this->stop($serverA);
            $this->stop($serverB);
            @unlink($log);
            @unlink($router);
        }
    }

    public function testHeadersAreReplacedOnTheReusedHandle(): void
    {
        $log = tempnam(sys_get_temp_dir(), 'bdc-log-');
        self::assertIsString($log);
        $port = self::freePort();
        $router = $this->router();
        $server = $this->startServer('127.0.0.1', $port, 'log', $log, 0, $port, $router);
        try {
            $this->waitFor('127.0.0.1', $port);
            $transport = new CurlTransport();
            $url = 'http://127.0.0.1:' . $port . '/data/ip-geolocation';
            $first = $transport->request('GET', $url, ['x-bdc-key: first-key', 'X-Test: alpha'], 5);
            $second = $transport->request('GET', $url, ['x-bdc-key: second-key', 'X-Test: beta'], 5);
            self::assertSame(200, $first->status);
            self::assertSame(200, $second->status);
            $lines = array_values(array_filter(explode("\n", (string) file_get_contents($log)), static fn (string $line): bool => str_starts_with($line, 'B')));
            self::assertCount(2, $lines);
            self::assertStringContainsString('first-key', $lines[0]);
            self::assertStringContainsString('alpha', $lines[0]);
            self::assertStringNotContainsString('second-key', $lines[0]);
            self::assertStringNotContainsString('beta', $lines[0]);
            self::assertStringContainsString('second-key', $lines[1]);
            self::assertStringContainsString('beta', $lines[1]);
            self::assertStringNotContainsString('first-key', $lines[1]);
            self::assertStringNotContainsString('alpha', $lines[1]);
        } finally {
            $this->stop($server);
            @unlink($log);
            @unlink($router);
        }
    }

    public function testTimeoutCoversTheResponseBody(): void
    {
        $log = tempnam(sys_get_temp_dir(), 'bdc-log-');
        self::assertIsString($log);
        $port = self::freePort();
        $router = $this->router();
        $server = $this->startServer('127.0.0.1', $port, 'stall', $log, 0, 0, $router);
        try {
            $this->waitFor('127.0.0.1', $port);
            $client = new BigDataCloudClient('test-key', 1, 'http://127.0.0.1:' . $port, 0, new CurlTransport());
            $started = microtime(true);
            try {
                $client->ipGeolocation->get();
                self::fail('expected a timeout');
            } catch (BigDataCloudException $e) {
                self::assertSame(ErrorKind::Network, $e->kind);
            }
            $elapsed = microtime(true) - $started;
            self::assertLessThan(4.0, $elapsed);
        } finally {
            $this->stop($server);
            @unlink($log);
            @unlink($router);
        }
    }

    private function router(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'bdc-router-');
        self::assertIsString($path);
        file_put_contents($path, <<<'PHP'
<?php
$mode = getenv('MODE') ?: '';
$log = getenv('LOG') ?: '';
$port = (int) ($_SERVER['SERVER_PORT'] ?? 0);
if ($mode === 'stall') {
    header('Content-Type: application/json');
    echo '{"partial":';
    flush();
    sleep(8);
    echo 'true}';
    return true;
}
if ($mode === 'redirect' && $port === (int) getenv('PORT_A')) {
    file_put_contents($log, "A\n", FILE_APPEND);
    header('Location: http://localhost:' . getenv('PORT_B') . ($_SERVER['REQUEST_URI'] ?? '/'), true, 302);
    return true;
}
file_put_contents($log, 'B' . "\t" . ($_SERVER['HTTP_X_BDC_KEY'] ?? '') . "\t" . ($_SERVER['HTTP_X_TEST'] ?? '') . "\n", FILE_APPEND);
header('Content-Type: application/json');
echo '{"ok":true}';
return true;
PHP);

        return $path;
    }

    /**
     * @return resource
     */
    private function startServer(string $bind, int $port, string $mode, string $log, int $portA, int $portB, string $router)
    {
        $env = getenv();
        if (!is_array($env)) {
            $env = [];
        }
        $env['MODE'] = $mode;
        $env['LOG'] = $log;
        $env['PORT_A'] = (string) $portA;
        $env['PORT_B'] = (string) $portB;
        $process = proc_open(
            [PHP_BINARY, '-S', $bind . ':' . $port, $router],
            [0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes,
            null,
            $env,
        );
        self::assertIsResource($process);

        return $process;
    }

    private function waitFor(string $host, int $port): void
    {
        $deadline = microtime(true) + 5;
        do {
            $socket = @fsockopen($host, $port, $errno, $error, 0.2);
            if (is_resource($socket)) {
                fclose($socket);

                return;
            }
            usleep(50_000);
        } while (microtime(true) < $deadline);
        self::fail('The test server on ' . $host . ':' . $port . ' did not start.');
    }

    /** @param resource $process */
    private function stop($process): void
    {
        proc_terminate($process);
        proc_close($process);
    }

    private static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $name = stream_socket_get_name($socket, false);
        fclose($socket);
        self::assertIsString($name);

        return (int) substr($name, (int) strrpos($name, ':') + 1);
    }
}
