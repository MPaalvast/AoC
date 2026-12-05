<?php

declare(strict_types=1);

namespace App\Advent\Application\Command\MarkSolved;

final readonly class MarkSolvedCommand
{
    public function __construct(
        public int $year,
        public int $day,
        public int $part
    ) {
    }
}
