<?php

namespace App\Advent\Infrastructure\Solution\Year2015\Day09;

use App\Advent\Domain\PuzzleSolver;
use App\Advent\Infrastructure\Solution\Registry\TSP\Map;
use App\Advent\Infrastructure\Solution\Registry\TSP\Type;
use App\Advent\Infrastructure\Solution\Registry\TSP\TspSolverInterface;

class Part1Solver implements PuzzleSolver
{
    public function year(): int { return 2015; }
    public function day(): int { return 9; }
    public function part(): int { return 1; }

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer,
        private TspSolverInterface $tspSolver
    ) {}

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $routeMap = $this->inputSanitizer->sanitize($input);
        $result = $this->tspSolver->solve(
            $routeMap->cities,
            new Map($routeMap->distances),
            Type::SHORTPATH
        );

        return (string) $result->totalDistance;
    }
}
