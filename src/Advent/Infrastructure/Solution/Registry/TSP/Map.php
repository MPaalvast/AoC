<?php

namespace App\Advent\Infrastructure\Solution\Registry\TSP;

class Map implements DistanceCalculatorInterface
{
    private array $distances;

    public function __construct(array $distances) {
        $this->distances = $distances;
    }

    public function calculate(int $from, int $to): float {
        return (float) $this->distances[$from][$to];
    }

    public function size(): int {
        return count($this->distances);
    }
}
