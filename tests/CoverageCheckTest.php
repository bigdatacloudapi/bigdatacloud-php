<?php

declare(strict_types=1);

namespace BigDataCloud\Tests;

use PHPUnit\Framework\TestCase;

final class CoverageCheckTest extends TestCase
{
    public function testRealTreePasses(): void
    {
        [$code, $output] = $this->runCheck([]);
        self::assertSame(0, $code, $output);
        self::assertStringContainsString('26 endpoints checked, 0 failure(s), 0 warning(s)', $output);
    }

    public function testUnknownDataPathFails(): void
    {
        $dir = sys_get_temp_dir() . '/bdc-coverage-' . bin2hex(random_bytes(4));
        mkdir($dir);
        $slug = implode('-', ['not', 'a', 'public', 'endpoint']);
        file_put_contents($dir . '/bad.php', "<?php\n\$path = '/data/" . $slug . "';\n");
        try {
            [$code, $output] = $this->runCheck([$dir]);
            self::assertSame(1, $code, $output);
            self::assertStringContainsString('/data/' . $slug, $output);
        } finally {
            unlink($dir . '/bad.php');
            rmdir($dir);
        }
    }

    /**
     * @param list<string> $extraDocs
     * @return array{0: int, 1: string}
     */
    private function runCheck(array $extraDocs): array
    {
        $root = dirname(__DIR__);
        $command = [
            'python3',
            $root . '/scripts/sdk_coverage_check.py',
            '--manifest',
            $root . '/endpoints.json',
            '--src',
            $root . '/src',
            '--docs',
            $root . '/README.md',
            '--docs',
            $root . '/CHANGELOG.md',
            '--docs',
            $root . '/samples',
            '--docs',
            $root . '/tests',
        ];
        foreach ($extraDocs as $doc) {
            $command[] = '--docs';
            $command[] = $doc;
        }
        $spec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = proc_open($command, $spec, $pipes, $root);
        self::assertIsResource($process);
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        return [proc_close($process), $output];
    }
}
