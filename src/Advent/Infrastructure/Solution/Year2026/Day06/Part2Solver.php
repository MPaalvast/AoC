<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use App\Advent\Domain\PuzzleSolver;
use RuntimeException;

final readonly class Part2Solver implements PuzzleSolver
{
    private const array EXPECTED_POSITIONS = [
        1 => ['x' => 47, 'y' => 30],
        2 => ['x' => 29, 'y' => 59],
        3 => ['x' => 56, 'y' => 35],
    ];

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer,
        private ConnectionLayoutBuilder $layoutBuilder,
        private ExpectedPositionMatcher $positionMatcher,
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
        return 2;
    }

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $connections = $this->inputSanitizer->sanitize($input);

        foreach ($this->layoutBuilder->buildCandidates($connections) as $candidate) {
            $layout = $this->positionMatcher->align($candidate, self::EXPECTED_POSITIONS);
            if ($layout === null || !$this->layoutBuilder->isValid($layout, $connections)) {
                continue;
            }

            $targetPosition = $layout->positionOf('2026');
            if ($targetPosition !== null) {
                return $targetPosition->toString();
            }
        }

        throw new RuntimeException('Unable to build a layout matching the expected point positions.');
    }
}
