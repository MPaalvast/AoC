<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Solution\Year2026\Day11;

use App\Advent\Infrastructure\Solution\Year2026\Day11\ValueObject\Calculation;

final class InputSanitizer
{
    public function sanitize(string $input): array
    {
        $calculations = [];
        $rows = preg_split("/\r\n|\n|\r/", $input) ?: [];
        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                continue;
            }

            $calculationParts = explode(' ', $row);
            $actionType = $calculationParts[3];
            $newCalculation = new Calculation(
                actionType: $actionType,
                actionValue: $actionType === '+' ? (int)$calculationParts[4] : (int)$calculationParts[2],
            );
            if (isset($calculationParts[5]) && $calculationParts[5] === 'if') {
                $newCalculation
                    ->setHasCondition(true)
                    ->setConditionType($calculationParts[7])
                    ->setConditionValue((int)$calculationParts[8]);
            }
            $calculations[] = $newCalculation;
        }

        return $calculations;
    }
}
