<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject;

final readonly class ConnectionLayout
{
    /**
     * @param array<string, GridPosition> $positions
     * @param array<int, array<int, string>> $grid
     */
    public function __construct(
        private array $positions,
        private array $grid,
    ) {
    }

    public function positionOf(string $pointName): ?GridPosition
    {
        return $this->positions[$pointName] ?? null;
    }

    public function pointAt(int $x, int $y): ?string
    {
        return $this->grid[$x][$y] ?? null;
    }

    /**
     * @return array<string, GridPosition>
     */
    public function positions(): array
    {
        return $this->positions;
    }

    /**
     * @return array<int, array<int, string>>
     */
    public function grid(): array
    {
        return $this->grid;
    }

    public function translated(int $offsetX, int $offsetY): self
    {
        $positions = [];
        $grid = [];
        foreach ($this->positions as $pointName => $position) {
            $translatedPosition = new GridPosition(
                $position->x + $offsetX,
                $position->y + $offsetY,
            );
            $positions[$pointName] = $translatedPosition;
            $grid[$translatedPosition->x][$translatedPosition->y] = $pointName;
        }

        return new self($positions, $grid);
    }
}
