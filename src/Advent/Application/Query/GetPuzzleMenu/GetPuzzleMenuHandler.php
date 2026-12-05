<?php

declare(strict_types=1);

namespace App\Advent\Application\Query\GetPuzzleMenu;

use App\Advent\Domain\SolvedPartStore;
use App\Advent\Domain\SolutionRegistry;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetPuzzleMenuHandler
{
    public function __construct(
        private SolutionRegistry $solutionRegistry,
        private SolvedPartStore $solvedPartStore
    ) {
    }

    public function __invoke(GetPuzzleMenuQuery $query): PuzzleMenuView
    {
        $index = $this->solutionRegistry->index();
        $years = array_keys($index);
        $days = $query->year !== null ? array_keys($index[$query->year] ?? []) : [];
        $parts = $query->year !== null && $query->day !== null
            ? ($index[$query->year][$query->day] ?? [])
            : [];

        $dayProgresses = [];
        if ($query->year !== null) {
            foreach ($index[$query->year] ?? [] as $day => $availableParts) {
                $dayProgresses[$day] = [
                    1 => $this->statusForPart($availableParts, $query->year, (int) $day, 1),
                    2 => $this->statusForPart($availableParts, $query->year, (int) $day, 2),
                ];
            }
        }

        $partStatuses = [];
        if ($query->year !== null && $query->day !== null) {
            $partStatuses = [
                1 => $this->statusForPart($parts, $query->year, $query->day, 1),
                2 => $this->statusForPart($parts, $query->year, $query->day, 2),
            ];
        }

        return new PuzzleMenuView(
            years: $years,
            days: $days,
            parts: $parts,
            dayProgresses: $dayProgresses,
            partStatuses: $partStatuses,
            index: $index,
            selectedYear: $query->year,
            selectedDay: $query->day,
            selectedPart: $query->part
        );
    }

    /**
     * @param int[] $availableParts
     */
    private function statusForPart(array $availableParts, int $year, int $day, int $part): string
    {
        if (!in_array($part, $availableParts, true)) {
            return '';
        }

        return $this->solvedPartStore->isSolved($year, $day, $part) ? 'solved' : 'not_started';
    }
}
