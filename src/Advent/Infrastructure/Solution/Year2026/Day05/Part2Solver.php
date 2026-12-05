<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day05;

use App\Advent\Domain\PuzzleSolver;
use App\Advent\Infrastructure\Solution\Year2026\Day05\ValueObject\Microwave;

final class Part2Solver implements PuzzleSolver
{
    public function year(): int { return 2026; }
    public function day(): int { return 5; }
    public function part(): int { return 2; }

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {}

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $sanitizedInput = $this->inputSanitizer->sanitize($input);
        $microwave = new Microwave(
            options: $sanitizedInput,
            limitMaxNumber: true
        );

        return (string) $microwave->getSumedTotal();
    }
}
