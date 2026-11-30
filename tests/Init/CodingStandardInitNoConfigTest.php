<?php

declare(strict_types=1);

namespace PrikotovCodingStandard\Tests\Init;

use PHPUnit\Framework\TestCase;
use PrikotovCodingStandard\Metrics\DirectoryRemover;

final class CodingStandardInitNoConfigTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/coding-standard-init-no-config-' . bin2hex(random_bytes(6));
        mkdir($this->directory, 0777, true);
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->directory);
    }

    public function testForceWithNoConfigKeepsExistingConfigurationAndRefreshesDocs(): void
    {
        $config = $this->directory . '/.coding-standard.php';
        $custom = "<?php\n\ndeclare(strict_types=1);\n\nreturn ['docs_path' => 'docs/conventions', 'custom_marker' => 'keep-me'];\n";
        file_put_contents($config, $custom);
        $docsIndex = $this->directory . '/docs/conventions/index.md';
        mkdir(dirname($docsIndex), 0777, true);
        file_put_contents($docsIndex, "# Stale index\n");

        $output = $this->runInit(['--force', '--no-config']);

        self::assertStringContainsString('Skip     .coding-standard.php (--no-config)', $output);
        self::assertSame($custom, (string) file_get_contents($config));
        self::assertStringNotContainsString('custom_marker', (string) file_get_contents($docsIndex));
        self::assertStringContainsString('Updated  docs/conventions/index.md', $output);
    }

    public function testNoConfigDoesNotCreateConfigurationInFreshDirectory(): void
    {
        $output = $this->runInit(['--no-config']);

        self::assertStringContainsString('Skip     .coding-standard.php (--no-config)', $output);
        self::assertFileDoesNotExist($this->directory . '/.coding-standard.php');
        self::assertFileExists($this->directory . '/docs/conventions/index.md');
    }

    public function testForceWithoutFlagStillOverwritesConfiguration(): void
    {
        $config = $this->directory . '/.coding-standard.php';
        $custom = "<?php\n\nreturn ['custom_marker' => 'must-be-replaced'];\n";
        file_put_contents($config, $custom);

        $output = $this->runInit(['--force']);

        self::assertStringContainsString('Updated  .coding-standard.php', $output);
        $written = (string) file_get_contents($config);
        self::assertStringNotContainsString('must-be-replaced', $written);
        self::assertStringContainsString("'docs_path' => 'docs/conventions'", $written);
    }

    /** @param list<string> $arguments */
    private function runInit(array $arguments = []): string
    {
        $command = [
            PHP_BINARY,
            dirname(__DIR__, 2) . '/bin/coding-standard-init',
            '--no-deptrac',
            '--no-exceptions',
            ...$arguments,
        ];
        $process = proc_open($command, [
            0 => ['file', '/dev/null', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ], $pipes, $this->directory);

        self::assertIsResource($process);

        $stdout = (string) stream_get_contents($pipes[1]);
        $stderr = (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($process);

        self::assertSame(0, $exit, 'Init failed.' . PHP_EOL . $stderr . PHP_EOL . $stdout);

        return $stdout . $stderr;
    }

    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        (new DirectoryRemover())->remove($directory);
    }
}
