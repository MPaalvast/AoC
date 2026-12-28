<?php

declare(strict_types=1);

namespace App\Tests\Unit\Year2026;

use App\Advent\Infrastructure\Solution\Year2026\Day01\InputSanitizer;
use App\Advent\Infrastructure\Solution\Year2026\Day01\InputValidator;
use App\Advent\Infrastructure\Solution\Year2026\Day01\Part1Solver;
use App\Advent\Infrastructure\Solution\Year2026\Day01\Part2Solver;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class Day01Test extends TestCase
{
    public function testSanitizerRemovesTrailingAndEmptyLines(): void
    {
        $sanitizer = new InputSanitizer();

        self::assertSame(
            ['100', '100', '200'],
            $sanitizer->sanitize("100\r\n100\r\n200\r\n")
        );
    }

    public function testValidatorRejectsInvalidRows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected: a number.');

        (new InputValidator())->validate("100\nabc\n200");
    }

    public function testValidatorRejectsEmptyInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Input must contain at least one number.');

        (new InputValidator())->validate(" \n ");
    }

    public function testPartOneReturnsProductOfThreeMostFrequentValues(): void
    {
        $solver = new Part1Solver(new InputValidator(), new InputSanitizer());

        self::assertSame(
            '6000000',
            $solver->solve("100\n100\n100\n200\n200\n300\n")
        );
    }

    public function testPartTwoReturnsProductOfThreeLeastFrequentValues(): void
    {
        $solver = new Part2Solver(new InputValidator(), new InputSanitizer());

        self::assertSame(
            '6000000',
            $solver->solve("100\n100\n100\n200\n200\n300\n")
        );
    }
}
