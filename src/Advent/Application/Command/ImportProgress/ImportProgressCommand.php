<?php

declare(strict_types=1);

namespace App\Advent\Application\Command\ImportProgress;

use App\Advent\Domain\SolvedPartStore;
use App\Advent\Infrastructure\Progress\JsonSolvedPartStore;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:progress:import-json',
    description: 'Importeer opgeloste onderdelen uit het oude JSON-bestand naar de database',
)]
final class ImportProgressCommand extends Command
{
    public function __construct(
        private readonly SolvedPartStore $target,
        private readonly string $defaultPath,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            'path',
            InputArgument::OPTIONAL,
            'Pad naar het oude solved_parts.json-bestand',
            $this->defaultPath,
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = (string) $input->getArgument('path');

        if (!is_file($path)) {
            $io->warning(sprintf('Bestand %s niet gevonden; niets te importeren.', $path));

            return Command::SUCCESS;
        }

        $imported = 0;
        foreach ((new JsonSolvedPartStore($path))->all() as $year => $days) {
            foreach ($days as $day => $parts) {
                foreach (array_keys($parts) as $part) {
                    $this->target->markSolved((int) $year, (int) $day, (int) $part);
                    ++$imported;
                }
            }
        }

        $io->success(sprintf('%d opgeloste onderdelen geïmporteerd.', $imported));

        return Command::SUCCESS;
    }
}
