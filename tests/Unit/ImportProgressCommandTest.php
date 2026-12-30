<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Advent\Application\Command\ImportProgress\ImportProgressCommand;
use App\Advent\Domain\SolvedPartStore;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class ImportProgressCommandTest extends TestCase
{
    public function testImportsSolvedPartsFromLegacyJsonFile(): void
    {
        $path = sys_get_temp_dir().'/aoc-import-'.bin2hex(random_bytes(4)).'.json';
        file_put_contents($path, json_encode([
            '2026' => [
                '1' => ['1' => true],
                '2' => ['1' => true, '2' => true],
            ],
        ], JSON_THROW_ON_ERROR));

        $target = new class implements SolvedPartStore {
            /** @var array<string, bool> */
            public array $solved = [];

            public function isSolved(int $year, int $day, int $part): bool
            {
                return isset($this->solved[sprintf('%d-%d-%d', $year, $day, $part)]);
            }

            public function markSolved(int $year, int $day, int $part): void
            {
                $this->solved[sprintf('%d-%d-%d', $year, $day, $part)] = true;
            }

            public function markOpen(int $year, int $day, int $part): void
            {
                unset($this->solved[sprintf('%d-%d-%d', $year, $day, $part)]);
            }
        };

        try {
            $tester = new CommandTester(new ImportProgressCommand($target, $path));
            $exitCode = $tester->execute(['path' => $path]);

            self::assertSame(0, $exitCode);
            self::assertTrue($target->isSolved(2026, 1, 1));
            self::assertTrue($target->isSolved(2026, 2, 1));
            self::assertTrue($target->isSolved(2026, 2, 2));
            self::assertCount(3, $target->solved);
            self::assertStringContainsString('3 opgeloste onderdelen geïmporteerd.', $tester->getDisplay());
        } finally {
            @unlink($path);
        }
    }

    public function testSucceedsWithoutChangesWhenLegacyFileIsMissing(): void
    {
        $path = sys_get_temp_dir().'/aoc-import-missing-'.bin2hex(random_bytes(4)).'.json';
        $target = new class implements SolvedPartStore {
            public function isSolved(int $year, int $day, int $part): bool
            {
                return false;
            }

            public function markSolved(int $year, int $day, int $part): void
            {
                self::fail('Er mogen geen wijzigingen worden geschreven.');
            }

            public function markOpen(int $year, int $day, int $part): void
            {
                self::fail('Er mogen geen wijzigingen worden geschreven.');
            }
        };

        $tester = new CommandTester(new ImportProgressCommand($target, $path));
        $exitCode = $tester->execute(['path' => $path]);

        self::assertSame(0, $exitCode);
        self::assertStringContainsString('niet gevonden', $tester->getDisplay());
    }
}
