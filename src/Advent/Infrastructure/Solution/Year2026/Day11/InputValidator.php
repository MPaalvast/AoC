<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day11;

use InvalidArgumentException;

final class InputValidator
{
    public function validate(string $input): void
    {
        $input = trim($input);
        if ($input === '') {
            throw new InvalidArgumentException('Input must not be empty.');
        }

        $rows = preg_split("/\r\n|\n|\r/", $input);
        if ($rows === false) {
            throw new InvalidArgumentException('Input could not be split into rows.');
        }

        foreach ($rows as $row) {
            $trimmedRow = trim($row);
            if ($trimmedRow === '') {
                continue;
            }

            if (!preg_match('/^acc = (?:acc \+ -?\d+|-?\d+ - acc)(?: if acc [<>] -?\d+)?$/', $trimmedRow)) {
                throw new InvalidArgumentException(
                    sprintf('Invalid row format: "%s".', $trimmedRow)
                );
            }
        }
    }
}
