<?php

declare(strict_types=1);

namespace App\Advent\Application\Command\MarkSolved;

use App\Advent\Domain\SolvedPartStore;
use App\Advent\Domain\SolutionRegistry;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class MarkSolvedHandler
{
    public function __construct(
        private SolvedPartStore $solvedPartStore,
        private SolutionRegistry $solutionRegistry
    ) {
    }

    public function __invoke(MarkSolvedCommand $command): void
    {
        $parts = $this->solutionRegistry->index()[$command->year][$command->day] ?? [];
        if (!in_array($command->part, $parts, true)) {
            throw new \InvalidArgumentException('Puzzle not found.');
        }

        $this->solvedPartStore->markSolved($command->year, $command->day, $command->part);
    }
}
