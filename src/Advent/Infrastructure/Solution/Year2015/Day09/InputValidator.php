<?php

namespace App\Advent\Infrastructure\Solution\Year2015\Day09;

use InvalidArgumentException;

class InputValidator
{
    public function validate(string $input): void
    {
        // Split by newlines and remove empty lines
        $rows = array_filter(explode("\n", $input), fn(string $line) => trim($line) !== '');

        if ($rows === []) {
            throw new InvalidArgumentException('Input must contain at least one route.');
        }

        foreach ($rows as $row) {
            $trimmedRow = trim($row);

            // Validate each row individually. Negate (!) so we throw on mismatch.
            if (!preg_match('/^([A-Za-z]+) to ([A-Za-z]+) = (\d+)$/', $trimmedRow)) {
                throw new InvalidArgumentException(
                    sprintf('Invalid row format: "%s".', $trimmedRow)
                );
            }
        }
    }
}
