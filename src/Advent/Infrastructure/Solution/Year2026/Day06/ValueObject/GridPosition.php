<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject;

final readonly class GridPosition
{
    public function __construct(
        public int $x,
        public int $y,
    ) {
    }

    public function toString(): string
    {
        return sprintf('%d,%d', $this->x, $this->y);
    }
}
