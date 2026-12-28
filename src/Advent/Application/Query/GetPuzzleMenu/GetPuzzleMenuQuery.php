<?php

declare(strict_types=1);

namespace App\Advent\Application\Query\GetPuzzleMenu;

final readonly class GetPuzzleMenuQuery
{
    public function __construct(
        public ?int $year = null,
        public ?int $day = null,
        public ?int $part = null
    ) {
    }
}
