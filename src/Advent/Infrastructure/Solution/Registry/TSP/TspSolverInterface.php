<?php

namespace App\Advent\Infrastructure\Solution\Registry\TSP;

interface TspSolverInterface
{
    public function solve(array $cities, Map $map, Type $type): TspResult;
}
