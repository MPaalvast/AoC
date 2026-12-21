<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day07;

use App\Advent\Infrastructure\Solution\Year2026\Day07\ValueObject\Location;

final class InputSanitizer
{
    /**
     * @return array<string, Location>
     */
    public function sanitize(string $input): array
    {
        $locations = [];
        $locationIds = [];
        $rows = preg_split("/\r\n|\n|\r/", $input) ?: [];
        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                continue;
            }

            $stringParts = explode(' ', $row);
            if ($stringParts[2] === 'at') {
                $location = explode(',', $stringParts[3]);
                $locationIds[$stringParts[0]] = true;
                $locations[] = new Location(
                    name: $stringParts[0],
                    action: 'at',
                    solved: true,
                    x: (int)$location[0],
                    y: (int)$location[1]
                );
            } elseif ($stringParts[3] === 'from') {
                $location = explode(',', $stringParts[2]);
                $locationIds[$stringParts[0]] = true;
                $locations[] = new Location(
                    name: $stringParts[0],
                    action: 'from',
                    solved: false,
                    valueFromLocation: $stringParts[4],
                    valueFromLeft: $location[0],
                    valueFromRight: $location[1]
                );
            } elseif ($stringParts[2] === 'between') {
                $locationIds[$stringParts[0]] = true;
                $locations[] = new Location(
                    name: $stringParts[0],
                    action: 'between',
                    solved: false,
                    valueBetweenLeft: $stringParts[3],
                    valueBetweenRight: $stringParts[5]
                );
            } else {
                throw new \InvalidArgumentException(sprintf('String is not recognized: %s', $row));
            }
        }

        return [$locationIds, $locations];
    }
}
