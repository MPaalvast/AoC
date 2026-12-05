<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2017\Day21;

use App\Advent\Domain\PuzzleSolver;

final readonly class Part1Solver implements PuzzleSolver
{
    public function year(): int
    {
        return 2017;
    }

    public function day(): int
    {
        return 21;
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
        $this->inputValidator->validate($input);
        $sanitizedInput = $this->inputSanitizer->sanitize($input);

        return '';
    }
}
