<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Advent\Presentation\Web\Controller\HealthController;
use PHPUnit\Framework\TestCase;

final class HealthControllerTest extends TestCase
{
    public function testReturnsOkWhenShareDirectoryIsWritable(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-health-'.bin2hex(random_bytes(4));
        mkdir($shareDir);

        try {
            $response = (new HealthController($shareDir))();

            self::assertSame(200, $response->getStatusCode());
            self::assertSame('{"status":"ok"}', $response->getContent());
        } finally {
            rmdir($shareDir);
        }
    }

    public function testReturnsServiceUnavailableWhenShareDirectoryIsMissing(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-health-missing-'.bin2hex(random_bytes(4));

        $response = (new HealthController($shareDir))();

        self::assertSame(503, $response->getStatusCode());
        self::assertSame('{"status":"unavailable"}', $response->getContent());
    }
}
