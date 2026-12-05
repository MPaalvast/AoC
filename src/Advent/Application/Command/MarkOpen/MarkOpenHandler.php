<?php

declare(strict_types=1);

namespace App\Advent\Application\Command\MarkOpen;

use App\Advent\Domain\SolvedPartStore;
use App\Advent\Domain\SolutionRegistry;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class MarkOpenHandler
{
    public function __construct(
        private SolvedPartStore $solvedPartStore,
        private SolutionRegistry $solutionRegistry
    ) {
    }

    public function __invoke(MarkOpenCommand $command): void
    {
        $parts = $this->solutionRegistry->index()[$command->year][$command->day] ?? [];
        if (!in_array($command->part, $parts, true)) {
            throw new \InvalidArgumentException('Puzzle not found.');
        }

        $this->solvedPartStore->markOpen($command->year, $command->day, $command->part);
    }
}
