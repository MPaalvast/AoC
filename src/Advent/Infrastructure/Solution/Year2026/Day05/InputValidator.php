<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day05;

use InvalidArgumentException;

final class InputValidator
{
    public function validate(string $input): void
    {
        $input = trim($input);
        if ($input === '') {
            throw new InvalidArgumentException('Input must Not be empty');
        }

        $parts = explode(" ", $input);

        foreach ($parts as $part) {
            $trimmedPart = trim($part);
            if ($trimmedPart=== '') {
                continue;
            }

            if (!preg_match('/^\[(?:\d+|[*\/]\d+|\d+->\d+|oct|bksp)]$/', $trimmedPart)) {
                throw new InvalidArgumentException(
                    sprintf('Invalid row format: "%s". Expected: [\d+] | [*\d+] | [/\d+] | [\d+->\d+] | [oct] | [bksp].', $trimmedPart)
                );
            }
        }
    }
}
