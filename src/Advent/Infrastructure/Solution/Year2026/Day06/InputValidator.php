<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day06;

use InvalidArgumentException;

final class InputValidator
{
    public function validate(string $input): void
    {
        $rows = array_filter(explode("\n", $input), fn(string $line) => trim($line) !== '');

        foreach ($rows as $row) {
            $trimmedRow = trim($row);

            if (!preg_match('/^\d+-\d+(?:,\d+)*$/', $trimmedRow)) {
                throw new InvalidArgumentException(
                    sprintf('Invalid row format: "%s". Expected: {nr}-{nr}[,{nr}]', $trimmedRow)
                );
            }
        }
    }
}
