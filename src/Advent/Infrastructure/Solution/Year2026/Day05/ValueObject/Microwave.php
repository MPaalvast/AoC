<?php

namespace App\Advent\Infrastructure\Solution\Year2026\Day05\ValueObject;

use InvalidArgumentException;

final class Microwave
{
    public array $allResults = [];
    public array $totalResults = [];
    public int $maxNumber = 9999;
    public function __construct(
        public array $options,
        public int $currentNumber = 0,
        public int $maxDepth = 3,
        public bool $limitMaxNumber = false,
    )
    {
        if ($this->limitMaxNumber) {
            $this->maxDepth = 999999999;
        }
        $this->calculateAllResults();
    }

    private function calculateAllResults(): void
    {
        $this->allResults = [0 => true];
        $this->totalResults = [0 => true];

        for ($press = 0; $press < $this->maxDepth; $press++) {
            $results = array_keys($this->allResults);
            $nextResults = $this->allResults;

            foreach ($results as $result) {
                foreach ($this->options as $option) {
                    match ($option['action']) {
                        'number' => $this->calculateNumber($nextResults, $result, $option['number']),
                        'times' => $this->calculateTimes($nextResults, $result, $option['number']),
                        'divide' => $this->calculateDivide($nextResults, $result, $option['number']),
                        'change' => $this->calculateChange($nextResults, $result, $option['from'], $option['to']),
                        'oct' => $this->calculateOct($nextResults, $result),
                        'backspace' => $this->calculateBackspace($nextResults, $result),
                        default => throw new InvalidArgumentException(
                            sprintf('Unsupported option: "%s".', $option['action'])
                        ),
                    };
                }
            }

            $this->allResults = $nextResults;
            if (empty(array_diff_key($this->allResults, $this->totalResults))) {
                break;
            }
            foreach (array_keys($this->allResults) as $number) {
                $this->totalResults[$number] = true;
            }
        }
    }

    private function calculateNumber(array &$results, int $result, int $number): void
    {
        $newNumber = $result === 0 ? $number : (int) ($result . $number);

        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }

        $results[$newNumber] = true;
    }

    private function calculateTimes(array &$results, int $result, int $number): void
    {
        $newNumber = $result * $number;
        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }
        $results[$newNumber] = true;
    }

    private function calculateDivide(array &$results, int $result, int $number): void
    {
        $newNumber = intdiv($result, $number);
        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }
        $results[$newNumber] = true;
    }

    private function calculateChange(array &$results, int $result, int $from, int $to): void
    {
        $newNumber = (int) str_replace((string) $from, (string) $to, (string) $result);
        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }
        $results[$newNumber] = true;
    }

    private function calculateOct(array &$results, int $result): void
    {
        $newNumber = (int) decoct($result);
        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }
        $results[$newNumber] = true;
    }

    private function calculateBackspace(array &$results, int $result): void
    {
        $text = (string) $result;
        $text = strlen($text) === 1 ? '' : substr($text, 0, -1);
        $newNumber = $text === '' ? 0 : (int) $text;
        if ($this->limitMaxNumber && $newNumber > $this->maxNumber) {
            return;
        }
        $results[$newNumber] = true;
    }

    public function getSumedTotal()
    {
        return array_sum(array_keys($this->totalResults));
    }
}
