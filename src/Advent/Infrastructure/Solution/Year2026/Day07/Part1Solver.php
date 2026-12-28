<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day07;

use App\Advent\Domain\PuzzleSolver;
use App\Advent\Infrastructure\Solution\Year2026\Day07\ValueObject\Location;

final readonly class Part1Solver implements PuzzleSolver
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
        return 1;
    }

    /** @var array<string, Location> */
    public array $locationMap;
    public array $locationIds;

    public function __construct(
        private InputValidator $inputValidator,
        private InputSanitizer $inputSanitizer
    ) {}

    public function solve(string $input): string
    {
        $this->inputValidator->validate($input);
        [$this->locationIds, $this->locationMap] = $this->inputSanitizer->sanitize($input);

        $actionList = $this->locationMap;
        $nrOudeRun = count($actionList);
        $nrNieuweRun = 0;

        while ($nrOudeRun !== $nrNieuweRun) {
            $openActions = [];
            while (!empty($actionList)) {
                $location = array_shift($actionList);
                if ($location->isSolved()) {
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
        }

        $shovel = array_find($this->locationMap, fn($obj) => $obj->name === 'SHOVEL');
        $x = array_find($this->locationMap, fn($obj) => $obj->name === 'JKNP');
        dump($x);
        if (null !== $shovel && $shovel->isSolved()) {
            return $shovel->getX() . ',' . $shovel->getY();
        }

        return 'Shovel not found!';
    }

    private function solveBetween(Location $location): bool
    {
        if (!isset($this->locationIds[$location->valueBetweenLeft], $this->locationIds[$location->valueBetweenRight])) {
            return true;
        }
        $left = array_find($this->locationMap, fn($obj) => $obj->name === $location->valueBetweenLeft);
        $right = array_find($this->locationMap, fn($obj) => $obj->name === $location->valueBetweenRight);
        if (null === $left || null === $right) {
            return true;
        }
        if (!$left->isSolved() || !$right->isSolved()) {
            return false;
        }

        $x = ($left->getX() + $right->getX()) / 2;
        $y = ($left->getY() + $right->getY()) / 2;

        $location->setX((int)$x);
        $location->setY((int)$y);
        $location->setSolved(true);

        return true;
    }

    private function solveFrom(Location $location): bool
    {
        if (!isset($this->locationIds[$location->valueFromLocation])) {
            return true;
        }
        $from = array_find($this->locationMap, fn($obj) => $obj->name === $location->valueFromLocation);
        if (null === $from) {
            return true;
        }
        if (!$from->isSolved()) {
            return false;
        }

        $x = $from->getX() + $location->valueFromLeft;
        $y = $from->getY() + $location->valueFromRight;

        $location->setX((int)$x);
        $location->setY((int)$y);
        $location->setSolved(true);

        return true;
    }
}
