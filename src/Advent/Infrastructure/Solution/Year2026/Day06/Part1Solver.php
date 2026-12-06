<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use App\Advent\Domain\PuzzleSolver;
use RuntimeException;

final readonly class Part1Solver implements PuzzleSolver
{
    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer,
        private ConnectionLayoutBuilder $layoutBuilder,
    ) {
    }

    public function year(): int
    {
        return 2026;
    }

    public function day(): int
    {
        return 6;
    }

    public function part(): int
    {
        return 1;
    }

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $connections = $this->inputSanitizer->sanitize($input);
        $layout = $this->layoutBuilder->build($connections, ['right', 'down', 'left', 'up']);
        $grid = $layout->grid();

        $x = intdiv(count($grid), 2);
        $y = intdiv(count($grid[0] ?? []), 2);
        $pointName = $layout->pointAt($x, $y);
        if ($pointName === null) {
            throw new RuntimeException('Unable to determine the center point.');
        }

        return $pointName;
    }
}
