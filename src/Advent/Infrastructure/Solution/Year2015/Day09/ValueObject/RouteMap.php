<?php

namespace App\Advent\Infrastructure\Solution\Year2015\Day09\ValueObject;

final readonly class RouteMap
{
    /**
     * @param list<int> $cities
     * @param array<int, array<int, int>> $distances
     */
    public function __construct(
        public array $cities,
        public array $distances
    ) {}
}
