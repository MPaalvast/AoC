<?php

declare(strict_types=1);

namespace App\Advent\Application\Query\GetPuzzleMenu;

final readonly class PuzzleMenuView
{
    /**
     * @param int[] $years
     * @param int[] $days
     * @param int[] $parts
     * @param array<int, array<int, string>> $dayProgresses
     * @param array<int, string> $partStatuses
     * @param array<int, array<int, int[]>> $index
     */
    public function __construct(
        public array $years,
        public array $days,
        public array $parts,
        public array $dayProgresses,
        public array $partStatuses,
        public array $index,
        public ?int $selectedYear,
        public ?int $selectedDay,
        public ?int $selectedPart
    ) {
    }
}
