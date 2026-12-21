<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day07;

use InvalidArgumentException;

final class InputValidator
{
    public function validate(string $input): void
    {
        $rows = array_filter(explode("\n", $input), fn(string $line) => trim($line) !== '');

        foreach ($rows as $row) {
            $trimmedRow = trim($row);

            if (!preg_match('/^(?:[A-Z]+ is at -?\d+,-?\d+|[A-Z]+ is [+-]\d+,[+-]\d+ from [A-Z]+|[A-Z]+ is between [A-Z]+ and [A-Z]+)$/', $trimmedRow)) {
                throw new InvalidArgumentException(
                    sprintf('Invalid row format: "%s". Expected: LETTER is at X,Y OR LETTER is +/-X,+/-Y from LETTER OR NAME is between LETTER and LETTER]', $trimmedRow)
                );
            }
        }
    }
}
