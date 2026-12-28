<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2015\Day15;

use App\Advent\Domain\PuzzleSolver;

final readonly class Part2Solver implements PuzzleSolver
{
    public function year(): int
    {
        return 2015;
    }

    public function day(): int
    {
        return 15;
    }

    public function part(): int
    {
        return 2;
    }

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {}

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $sanitizedInput = $this->inputSanitizer->sanitize($input);

        return '';
    }
}
