<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject\ConnectionLayout;

final class ExpectedPositionMatcher
{
    /**
     * @param array<int, array{x: int, y: int}> $expectedPositions
     */
    public function align(ConnectionLayout $layout, array $expectedPositions): ?ConnectionLayout
    {
        $anchorName = array_key_first($expectedPositions);
        if ($anchorName === null || !isset($expectedPositions[$anchorName])) {
            return null;
        }

        $anchorPosition = $layout->positionOf((string) $anchorName);
        if ($anchorPosition === null) {
            return null;
        }

        $offsetX = $expectedPositions[$anchorName]['x'] - $anchorPosition->x;
        $offsetY = $expectedPositions[$anchorName]['y'] - $anchorPosition->y;

        foreach ($expectedPositions as $pointName => $expectedPosition) {
            $position = $layout->positionOf((string) $pointName);
            if (
                $position === null
                || $position->x + $offsetX !== $expectedPosition['x']
                || $position->y + $offsetY !== $expectedPosition['y']
            ) {
                return null;
            }
        }

        return $layout->translated($offsetX, $offsetY);
    }
}
