<?php

namespace App\Advent\Infrastructure\Solution\Year2026\Day11\ValueObject;

use InvalidArgumentException;

final class Calculation
{
    public function __construct(
        private string $actionType,
        private int $actionValue,
        private bool $hasCondition = false,
        private ?string $conditionType = null,
        private ?int $conditionValue = null,
    )
    {
    }

    public function calculate(int $acc): int
    {
        if (!$this->conditionPassed($acc)) {
            return $acc;
        }

        return match ($this->actionType) {
            "+" => $acc + $this->actionValue,
            "-" => $this->actionValue - $acc,
            default => throw new InvalidArgumentException()
        };
    }

    private function conditionPassed(int $acc): bool
    {
        if (!$this->hasCondition) {
            return true;
        }
        return match ($this->conditionType) {
            "<" => $acc < $this->conditionValue,
            ">" => $acc > $this->conditionValue,
            default => false,
        };
    }

    public function setConditionType(string $conditionType)
    {
        $this->conditionType = $conditionType;
        return $this;
    }

    public function setConditionValue(int $conditionValue)
    {
        $this->conditionValue = $conditionValue;
        return $this;
    }

    public function setHasCondition(true $bool)
    {
        $this->hasCondition = $bool;
        return $this;
    }
}
