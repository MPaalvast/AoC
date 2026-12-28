<?php

declare(strict_types=1);

namespace App\Advent\Domain;

interface SolvedPartStore
{
    public function isSolved(int $year, int $day, int $part): bool;

    public function markSolved(int $year, int $day, int $part): void;

    public function markOpen(int $year, int $day, int $part): void;
}
