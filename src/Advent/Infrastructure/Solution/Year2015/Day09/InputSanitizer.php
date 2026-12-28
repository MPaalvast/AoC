<?php

namespace App\Advent\Infrastructure\Solution\Year2015\Day09;

use App\Advent\Infrastructure\Solution\Year2015\Day09\ValueObject\RouteMap;
use InvalidArgumentException;

final class InputSanitizer
{
    public function sanitize(string $input): RouteMap
    {
        $cityIndexes = [];
        $distances = [];

        foreach (preg_split('/\R/', trim($input)) ?: [] as $line) {
            $trimmedLine = trim($line);
            if (!preg_match('/^(?<from>[A-Za-z]+) to (?<to>[A-Za-z]+) = (?<distance>\d+)$/', $trimmedLine, $matches)) {
                throw new InvalidArgumentException(sprintf('Invalid row format: "%s".', $trimmedLine));
            }

            $from = $matches['from'];
            $to = $matches['to'];
            $distance = $matches['distance'];
            $cityIndexes[$from] ??= count($cityIndexes);
            $cityIndexes[$to] ??= count($cityIndexes);

            $fromIndex = $cityIndexes[$from];
            $toIndex = $cityIndexes[$to];
            $distance = (int) $distance;

            $distances[$fromIndex][$toIndex] = $distance;
            $distances[$toIndex][$fromIndex] = $distance;
        }

        $cityCount = count($cityIndexes);
        for ($from = 0; $from < $cityCount; $from++) {
            for ($to = 0; $to < $cityCount; $to++) {
                $distances[$from][$to] ??= $from === $to ? 0 : PHP_INT_MAX;
            }
        }

        return new RouteMap(array_values($cityIndexes), $distances);
    }
}
