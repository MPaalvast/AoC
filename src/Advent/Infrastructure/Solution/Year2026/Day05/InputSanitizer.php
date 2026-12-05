<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day05;

use InvalidArgumentException;

final class InputSanitizer
{
    public function sanitize(string $input): array
    {
        $options = preg_split('/\s+/', trim($input), -1, PREG_SPLIT_NO_EMPTY);
        $result = [];

        foreach ($options as $option) {
            $result[] = match (true) {
                preg_match('/^\[(\d+)]$/', $option, $matches) === 1 => [
                    'action' => 'number',
                    'number' => (int) $matches[1],
                ],
                preg_match('/^\[\*(\d+)]$/', $option, $matches) === 1 => [
                    'action' => 'times',
                    'number' => (int) $matches[1],
                ],
                preg_match('/^\[\/(\d+)]$/', $option, $matches) === 1 => [
                    'action' => 'divide',
                    'number' => (int) $matches[1],
                ],
                preg_match('/^\[(\d+)->(\d+)]$/', $option, $matches) === 1 => [
                    'action' => 'change',
                    'from' => (int) $matches[1],
                    'to' => (int) $matches[2],
                ],
                $option === '[oct]' => ['action' => 'oct'],
                $option === '[bksp]' => ['action' => 'backspace'],
                default => throw new InvalidArgumentException(sprintf('Unsupported option: "%s".', $option)),
            };
        }

        return $result;
    }
}
