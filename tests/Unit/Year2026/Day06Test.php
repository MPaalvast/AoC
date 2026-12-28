<?php

declare(strict_types=1);

namespace App\Tests\Unit\Year2026;

use App\Advent\Infrastructure\Solution\Year2026\Day06\ConnectionLayoutBuilder;
use App\Advent\Infrastructure\Solution\Year2026\Day06\ExpectedPositionMatcher;
use App\Advent\Infrastructure\Solution\Year2026\Day06\InputSanitizer;
use App\Advent\Infrastructure\Solution\Year2026\Day06\InputValidator;
use App\Advent\Infrastructure\Solution\Year2026\Day06\Part1Solver;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class Day06Test extends TestCase
{
    private const string SQUARE_INPUT = "1-2\n2-3\n3-4\n4-1\n";

    public function testPartOneReturnsCenterPoint(): void
    {
        $solver = new Part1Solver(
            new InputValidator(),
            new InputSanitizer(),
            new ConnectionLayoutBuilder(),
        );

        self::assertSame('3', $solver->solve(self::SQUARE_INPUT));
    }

    public function testBuilderCreatesAndValidatesConnectionLayout(): void
    {
        $connections = (new InputSanitizer())->sanitize(self::SQUARE_INPUT);
        $builder = new ConnectionLayoutBuilder();
        $layout = $builder->build($connections, ['right', 'down', 'left', 'up']);

        self::assertTrue($builder->isValid($layout, $connections));
        self::assertSame(0, $layout->positionOf('1')?->x);
        self::assertSame(1, $layout->positionOf('3')?->x);
        self::assertSame('3', $layout->pointAt(1, 1));
    }

    public function testPositionMatcherAlignsLayoutUsingExpectedAnchors(): void
    {
        $connections = (new InputSanitizer())->sanitize(self::SQUARE_INPUT);
        $layout = (new ConnectionLayoutBuilder())->build(
            $connections,
            ['right', 'down', 'left', 'up'],
        );

        $alignedLayout = (new ExpectedPositionMatcher())->align($layout, [
            1 => ['x' => 10, 'y' => 20],
            2 => ['x' => 10, 'y' => 21],
            3 => ['x' => 11, 'y' => 21],
        ]);

        self::assertNotNull($alignedLayout);
        self::assertSame('11,20', $alignedLayout->positionOf('4')?->toString());
    }

    public function testSanitizerHandlesTrailingNewline(): void
    {
        $connections = (new InputSanitizer())->sanitize(self::SQUARE_INPUT);

        self::assertCount(4, $connections);
    }

    public function testValidatorRejectsTrailingNeighbourSeparator(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new InputValidator())->validate('1-2,');
    }
}
