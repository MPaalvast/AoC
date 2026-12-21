<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day11;

use App\Advent\Domain\PuzzleSolver;
use App\Advent\Infrastructure\Solution\Year2026\Day11\ValueObject\Calculation;

final readonly class Part1Solver implements PuzzleSolver
{
    public function year(): int
    {
        return 2026;
    }

    public function day(): int
    {
        return 11;
    }

    public function part(): int
    {
        return 1;
    }

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {}

    public function solve(string $input): string
    {
        $acc = 2026;
        $this->inputValidator->validate($input);
        $sanitizedInput = $this->inputSanitizer->sanitize($input);

        /** @var Calculation $calculation */
        foreach ($sanitizedInput as $calculation) {
            $acc = $calculation->calculate($acc);
        }

        return (string)$acc;
    }
}
