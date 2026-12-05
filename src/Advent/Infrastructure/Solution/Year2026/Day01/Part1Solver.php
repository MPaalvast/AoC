<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day01;

use App\Advent\Domain\PuzzleSolver;

final readonly class Part1Solver implements PuzzleSolver
{
    public function year(): int { return 2026; }
    public function day(): int { return 1; }
    public function part(): int { return 1; }

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {}

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $sanitizedInput = $this->inputSanitizer->sanitize($input);

        $countedArray = array_count_values($sanitizedInput);
        arsort($countedArray);
        $dataArray = array_slice(array_keys($countedArray), 0, 3);

        return (string) array_product($dataArray);
    }
}
