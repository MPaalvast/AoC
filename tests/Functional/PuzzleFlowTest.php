<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Advent\Application\Command\RunSolution\RunSolutionCommand;
use App\Advent\Application\Command\RunSolution\RunSolutionHandler;
use App\Advent\Application\Query\GetPuzzle\GetPuzzleHandler;
use App\Advent\Application\Query\GetPuzzle\GetPuzzleQuery;
use App\Advent\Infrastructure\Solution\Registry\PhpClassSolutionRegistry;
use App\Advent\Infrastructure\Solution\Year2026\Day01\InputSanitizer;
use App\Advent\Infrastructure\Solution\Year2026\Day01\InputValidator;
use App\Advent\Infrastructure\Solution\Year2026\Day01\Part1Solver;
use PHPUnit\Framework\TestCase;

final class PuzzleFlowTest extends TestCase
{
    public function testMenuSelectionDataExists(): void
    {
        $registry = new PhpClassSolutionRegistry([
            new Part1Solver(new InputValidator(), new InputSanitizer()),
        ]);

        self::assertSame([2026 => [1 => [1]]], $registry->index());
    }

    public function testGetPuzzleAndRunSolutionFlow(): void
    {
        $registry = new PhpClassSolutionRegistry([
            new Part1Solver(new InputValidator(), new InputSanitizer()),
        ]);
        $getPuzzle = new GetPuzzleHandler($registry);
        $runSolution = new RunSolutionHandler($registry);

        $puzzle = $getPuzzle(new GetPuzzleQuery(2026, 1, 1));
        self::assertNotNull($puzzle);
        self::assertSame('Year 2026 Day 01', $puzzle->title);

        $result = $runSolution(new RunSolutionCommand(2026, 1, 1, "100\n100\n200\n"));
        self::assertSame('20000', $result->output);
    }
}
