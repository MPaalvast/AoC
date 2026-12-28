<?php

declare(strict_types=1);

namespace App\Tests\Unit\Year2015\Day09;

use App\Advent\Infrastructure\Solution\Year2015\Day09\InputSanitizer;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class InputSanitizerTest extends TestCase
{
    public function testSanitizeBuildsRouteMapFromNamedFields(): void
    {
        $routeMap = (new InputSanitizer())->sanitize("London to Dublin = 464\nLondon to Belfast = 518");

        self::assertSame([0, 1, 2], $routeMap->cities);

        foreach ([
            [0, 464, 518],
            [464, 0, PHP_INT_MAX],
            [518, PHP_INT_MAX, 0],
        ] as $from => $row) {
            foreach ($row as $to => $distance) {
                self::assertSame($distance, $routeMap->distances[$from][$to]);
            }
        }
    }

    public function testSanitizeRejectsInvalidRows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid row format: "invalid".');

        (new InputSanitizer())->sanitize("London to Dublin = 464\ninvalid");
    }
}
