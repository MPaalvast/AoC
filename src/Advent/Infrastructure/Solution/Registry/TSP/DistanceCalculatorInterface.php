<?php

namespace App\Advent\Infrastructure\Solution\Registry\TSP;

interface DistanceCalculatorInterface
{
    /**
     * Bereken de afstand tussen twee locatie-ID's.
     * @param int $from
     * @param int $to
     * @return float De afstand.
     */
    public function calculate(int $from, int $to): float;
}
