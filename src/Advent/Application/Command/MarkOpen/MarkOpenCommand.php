<?php

declare(strict_types=1);

namespace App\Advent\Application\Command\MarkOpen;

final readonly class MarkOpenCommand
{
    public function __construct(
        public int $year,
        public int $day,
        public int $part
    ) {
    }
}
