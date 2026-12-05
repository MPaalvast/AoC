<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day01;

final class InputSanitizer
{
    public function sanitize(string $input): array
    {
        $rows = preg_split("/\r\n|\n|\r/", trim($input));
        if ($rows === false) {
            return [];
        }

        return array_values(
            array_filter(
                $rows,
                static fn(string $row): bool => trim($row) !== ''
            )
        );
    }
}
