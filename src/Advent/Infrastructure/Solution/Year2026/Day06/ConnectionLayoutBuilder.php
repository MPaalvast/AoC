<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject\ConnectionLayout;
use App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject\GridPosition;
use App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject\LightConnection;
use InvalidArgumentException;
use SplQueue;

final class ConnectionLayoutBuilder
{
    private const array DIRECTIONS = ['right', 'down', 'left', 'up'];

    /**
     * @param array<string, LightConnection> $connections
     * @param list<string> $directionOrder
     */
    public function build(array $connections, array $directionOrder): ConnectionLayout
    {
        $startPoint = $this->findStartPoint($connections);
        $positions = [$startPoint->pointName => new GridPosition(0, 0)];
        $grid = [0 => [0 => $startPoint->pointName]];
        $currentPoint = $startPoint;
        $directionIndex = 0;
        $direction = $directionOrder[$directionIndex] ?? null;

        while (true) {
            $nextPoint = $this->nextPoint($currentPoint, $positions);
            if ($nextPoint === null) {
                break;
            }

            if ($direction === null) {
                throw new InvalidArgumentException('Direction order does not cover all corners.');
            }

            [$x, $y] = $this->move(
                $positions[$currentPoint->pointName],
                $direction,
            );
            $position = new GridPosition($x, $y);
            $positions[$nextPoint->pointName] = $position;
            $grid[$x][$y] = $nextPoint->pointName;
            $currentPoint = $nextPoint;

            if (count($nextPoint->neighbours()) === 2) {
                $direction = $directionOrder[++$directionIndex] ?? null;
            }
        }

        $this->placeRemainingConnections($connections, $positions, $grid);

        return new ConnectionLayout($positions, $grid);
    }

    /**
     * @param array<string, LightConnection> $connections
     * @return iterable<ConnectionLayout>
     */
    public function buildCandidates(array $connections): iterable
    {
        foreach ($this->permutations(self::DIRECTIONS) as $directionOrder) {
            yield $this->build($connections, $directionOrder);
        }
    }

    /**
     * @param array<string, LightConnection> $connections
     */
    public function isValid(ConnectionLayout $layout, array $connections): bool
    {
        $positions = $layout->positions();
        if (count($positions) !== count($connections)) {
            return false;
        }

        $occupiedLocations = [];
        foreach ($connections as $pointName => $connection) {
            $position = $positions[$pointName] ?? null;
            if ($position === null) {
                return false;
            }

            $locationKey = $position->x . ',' . $position->y;
            if (isset($occupiedLocations[$locationKey])) {
                return false;
            }
            $occupiedLocations[$locationKey] = true;

            foreach ($connection->neighbours() as $neighbour) {
                $neighbourPosition = $positions[$neighbour->pointName] ?? null;
                if (
                    $neighbourPosition === null
                    || abs($position->x - $neighbourPosition->x)
                        + abs($position->y - $neighbourPosition->y) !== 1
                ) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @param array<string, LightConnection> $connections
     */
    private function findStartPoint(array $connections): LightConnection
    {
        foreach ($connections as $connection) {
            if (count($connection->neighbours()) === 2) {
                return $connection;
            }
        }

        throw new InvalidArgumentException('No corner detected.');
    }

    /**
     * @param array<string, GridPosition> $positions
     */
    private function nextPoint(LightConnection $currentPoint, array $positions): ?LightConnection
    {
        foreach ($currentPoint->neighbours() as $neighbour) {
            if (isset($positions[$neighbour->pointName]) || count($neighbour->neighbours()) > 3) {
                continue;
            }

            return $neighbour;
        }

        return null;
    }

    /**
     * @return array{int, int}
     */
    private function move(GridPosition $position, string $direction): array
    {
        return match ($direction) {
            'right' => [$position->x, $position->y + 1],
            'down' => [$position->x + 1, $position->y],
            'left' => [$position->x, $position->y - 1],
            'up' => [$position->x - 1, $position->y],
            default => throw new InvalidArgumentException(sprintf('Direction %s not known.', $direction)),
        };
    }

    /**
     * @param array<string, LightConnection> $connections
     * @param array<string, GridPosition> $positions
     * @param array<int, array<int, string>> $grid
     */
    private function placeRemainingConnections(array $connections, array &$positions, array &$grid): void
    {
        $pointsToPlace = new SplQueue();
        foreach ($connections as $connection) {
            $pointsToPlace->enqueue($connection);
        }
        $failedAttempts = 0;

        while (!$pointsToPlace->isEmpty() && count($positions) < count($connections)) {
            /** @var LightConnection $point */
            $point = $pointsToPlace->dequeue();
            if (isset($positions[$point->pointName])) {
                continue;
            }

            $neighbourPositions = [];
            foreach ($point->neighbours() as $neighbour) {
                if (isset($positions[$neighbour->pointName])) {
                    $neighbourPositions[] = $positions[$neighbour->pointName];
                }
            }

            if (count($neighbourPositions) < 2) {
                $pointsToPlace->enqueue($point);
                if (++$failedAttempts >= count($connections) - count($positions)) {
                    break;
                }
                continue;
            }

            $position = $this->positionBetweenNeighbours($neighbourPositions, $grid);
            if ($position === null) {
                $pointsToPlace->enqueue($point);
                if (++$failedAttempts >= count($connections) - count($positions)) {
                    break;
                }
                continue;
            }

            $positions[$point->pointName] = $position;
            $grid[$position->x][$position->y] = $point->pointName;
            $failedAttempts = 0;
        }
    }

    /**
     * @param list<GridPosition> $neighbourPositions
     * @param array<int, array<int, string>> $grid
     */
    private function positionBetweenNeighbours(array $neighbourPositions, array $grid): ?GridPosition
    {
        [$first, $second] = $neighbourPositions;

        if ($first->x === $second->x) {
            return new GridPosition($first->x, min($first->y, $second->y) + 1);
        }

        if ($first->y === $second->y) {
            return new GridPosition(min($first->x, $second->x) + 1, $first->y);
        }

        $firstCandidate = new GridPosition($first->x, $second->y);
        if (!isset($grid[$firstCandidate->x][$firstCandidate->y])) {
            return $firstCandidate;
        }

        $secondCandidate = new GridPosition($second->x, $first->y);
        if (!isset($grid[$secondCandidate->x][$secondCandidate->y])) {
            return $secondCandidate;
        }

        return null;
    }

    /**
     * @param list<string> $items
     * @return list<list<string>>
     */
    private function permutations(array $items): array
    {
        if ($items === []) {
            return [[]];
        }

        $permutations = [];
        foreach ($items as $index => $item) {
            $remainingItems = $items;
            unset($remainingItems[$index]);

            foreach ($this->permutations(array_values($remainingItems)) as $permutation) {
                $permutations[] = [$item, ...$permutation];
            }
        }

        return $permutations;
    }
}
