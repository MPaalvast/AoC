<?php

namespace App\Advent\Infrastructure\Solution\Registry\TSP;

class TspSolver implements TspSolverInterface
{
    private bool $returnHome = false;

    public function __construct(
        private PermutationGenerator $generator,
        private DistanceCalculatorInterface $distanceCalculator
    )
    {
        $this->generator = $generator;
    }

    public function solve(array $cities, Map $map, Type $type = Type::SHORTPATH): TspResult
    {
        $shortestDistance = $type === Type::SHORTPATH ? PHP_INT_MAX : 0;
        $longestDistance = $type === Type::LONGPATH ? PHP_INT_MIN : PHP_INT_MAX;

        $shortestRoute = [];
        $longestRoute = [];

        // Gebruik de generator om alle permutaties te streamen en geheugen te besparen.
        $routeIterator = $this->generator->generate($cities);

        foreach ($routeIterator as $route) {
            // $route is één permutatie van alle steden.
            $currentDistance = $this->calculateRouteDistance($route, $map);

            if ($type === Type::SHORTPATH) {
                // Logica voor kortste route (MIN)
                if ($currentDistance < $shortestDistance) {
                    $shortestDistance = $currentDistance;
                    $shortestRoute = $route;
                }
            } elseif ($type === Type::LONGPATH) {
                // Logica voor langste route (MAX)
                if ($currentDistance > $longestDistance) {
                    $longestDistance = $currentDistance;
                    $longestRoute = $route;
                }
            }
        }

        // Bepaal welke resultaten te retourneren zijn
        if ($type === Type::SHORTPATH) {
            return new TspResult($shortestRoute, $shortestDistance);
        } else {
            // Indien LONGPATH, retourneren we de longest resultaten
            return new TspResult($longestRoute, $longestDistance);
        }
    }

// Bereken totale afstand van een route
    private function calculateRouteDistance(array $route, DistanceCalculatorInterface $calculator): float
    {
        $distance = 0;
        $cityCount = count($route);

        for ($i = 0; $i < $cityCount - 1; $i++) {
            $distance += $calculator->calculate($route[$i], $route[$i + 1]);
        }

        if ($this->returnHome) {
            // Terug naar de beginstad
            $distance += $calculator->calculate($route[$cityCount - 1], $route[0]);
        }

        return $distance;
    }

    public function setReturnHome(bool $returnHome): self
    {
        $this->returnHome = $returnHome;
        return $this;
    }
}
