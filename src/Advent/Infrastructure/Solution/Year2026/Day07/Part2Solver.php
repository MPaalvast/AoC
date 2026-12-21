<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day07;

use App\Advent\Domain\PuzzleSolver;
use App\Advent\Infrastructure\Solution\Year2026\Day07\ValueObject\Location;

final class Part2Solver implements PuzzleSolver
{
    public function year(): int
    {
        return 2026;
    }

    public function day(): int
    {
        return 7;
    }

    public function part(): int
    {
        return 2;
    }


    public array $solvedList;
    public array $locationIds;

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {
        $this->solvedList = [];
        $this->locationIds = [];
    }

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        $this->inputValidator->validate($input);
        /** @var array<string, Location> $locationMap */
        [$this->locationIds, $locationMap] = $this->inputSanitizer->sanitize($input);

        $actionList = $locationMap;
        $nrOudeRun = count($actionList);
        $nrNieuweRun = 0;
        while ($nrOudeRun !== $nrNieuweRun) {
            $openActions = [];
            while (!empty($actionList)) {
                $location = array_shift($actionList);

                if (
                    $location->action === 'at'
                ) {
                    $this->solvedList[$location->name] = ['x' => $location->getX(), 'y' => $location->getY()];
                    continue;
                }

                if (
                    $location->action === 'between' &&
                    $this->solveBetween($location)
                ) {
                    continue;
                }

                if (
                    $location->action === 'from' &&
                    $this->solveFrom($location)
                ) {
                    continue;
                }

                $openActions[] = $location;
            }

            $nrOudeRun = $nrNieuweRun;
            $nrNieuweRun = count($openActions);
            $actionList = $openActions;

            dump($nrOudeRun, $nrNieuweRun);
        }

        dump($openActions);
        dump($this->solvedList);
//        $x = array_find($locationMap, fn($obj) => $obj->name === 'X');
//        dump($x);

        $solvedList = [];

        // loop door de locationMap heen.
        // Als een antwoord gevonden is dan moet die in een solution lijst worden gezet. En uit de loop gehaald worden
        // de controle moet nu worden bij between
            // X = C between D
            // kijk naar of 2 van de 3 bekend zijn
                // X en C bekend is (X - C) + X
                // X en D bekend is X - (D - X)
                // C dn D bekend is (C + D) / 2
        // de controle bij from
            // X = +10.-10 from C
            // Als X of C bekend is
                // C = X -10.+10
                // X = C +10.-10

        // Als de key die nog niet bekend is wordt gevonden.
        // Dan moet die Location aangemaakt worden en moet hij toegevoegd worden aan de solution lijst worden toegevoegd.

        return '';
    }

    private function solveBetween(Location $location): bool
    {
        $existsA = isset($this->solvedList[$location->name]);
        $existsB = isset($this->solvedList[$location->valueBetweenLeft]);
        $existsC = isset($this->solvedList[$location->valueBetweenRight]);

        if (($existsA + $existsB + $existsC) < 2) {
            return false;
        }

         if (!$existsA) {
             $key = $location->name;
             $x = ($this->solvedList[$location->valueBetweenLeft]['x'] + $this->solvedList[$location->valueBetweenRight]['x']) / 2;
             $y = ($this->solvedList[$location->valueBetweenLeft]['y'] + $this->solvedList[$location->valueBetweenRight]['y']) / 2;
         } elseif (!$existsB) {
             $key = $location->valueBetweenLeft;
             $x = $this->solvedList[$location->name]['x'] - ($this->solvedList[$location->valueBetweenRight]['x'] - $this->solvedList[$location->name]['x']);
             $y = $this->solvedList[$location->name]['y'] - ($this->solvedList[$location->valueBetweenRight]['y'] - $this->solvedList[$location->name]['y']);
         } else {
             $key = $location->valueBetweenRight;
             $x = ($this->solvedList[$location->name]['x'] - $this->solvedList[$location->valueBetweenLeft]['x']) + $this->solvedList[$location->name]['x'];
             $y = ($this->solvedList[$location->name]['y'] - $this->solvedList[$location->valueBetweenLeft]['y']) + $this->solvedList[$location->name]['y'];
         }

        $this->solvedList[$key] = [
            'x' => $x,
            'y' => $y,
        ];

        return true;
    }

    private function solveFrom(Location $location): bool
    {
        $existsA = isset($this->solvedList[$location->name]);
        $existsB = isset($this->solvedList[$location->valueFromLocation]);

        if (($existsA + $existsB) < 1) {
            return false;
        }

        if (!$existsA) {
            $key = $location->name;
            $x = $this->solvedList[$location->valueFromLocation]['x'] + $location->valueFromLeft;
            $y = $this->solvedList[$location->valueFromLocation]['y'] + $location->valueFromRight;
        } else {
            $key = $location->valueFromLocation;
            $x = $this->solvedList[$location->name]['x'] + ($location->valueFromLeft * -1);
            $y = $this->solvedList[$location->name]['y'] + ($location->valueFromRight * -1);
        }

        $this->solvedList[$key] = [
            'x' => $x,
            'y' => $y,
        ];

        return true;
    }
}
