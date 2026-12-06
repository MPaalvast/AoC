<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject\LightConnection;

final class InputSanitizer
{
    /**
     * @return array<string, LightConnection>
     */
    public function sanitize(string $input): array
    {
        $connections = [];
        $rows = preg_split("/\r\n|\n|\r/", $input) ?: [];
        foreach ($rows as $row) {
            if (trim($row) === '') {
                continue;
            }

            [$pointA, $bPoints] = explode('-', $row);
            if (!isset($connections[$pointA])) {
                $connections[$pointA] = new LightConnection($pointA);
            }
            foreach (explode(',', $bPoints) as $pointB) {
                if (!isset($connections[$pointB])) {
                    $connections[$pointB] = new LightConnection($pointB);
                }
                $connections[$pointA]->addNeighbour($connections[$pointB]);
            }
        }

        return $connections;
    }
}
