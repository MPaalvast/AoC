<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Advent\Presentation\Web\Controller\HealthController;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use PHPUnit\Framework\TestCase;

final class HealthControllerTest extends TestCase
{
    public function testReturnsOkWhenShareDirectoryIsWritable(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-health-'.bin2hex(random_bytes(4));
        mkdir($shareDir);

        try {
            $response = (new HealthController($shareDir, $this->createConnection()))();

            self::assertSame(200, $response->getStatusCode());
            self::assertSame('{"status":"ok"}', $response->getContent());
        } finally {
            rmdir($shareDir);
        }
    }

    public function testReturnsServiceUnavailableWhenShareDirectoryIsMissing(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-health-missing-'.bin2hex(random_bytes(4));

        $response = (new HealthController($shareDir, $this->createConnection()))();

        self::assertSame(503, $response->getStatusCode());
        self::assertSame('{"status":"unavailable"}', $response->getContent());
    }

    public function testReadyReturnsOkWhenDatabaseSchemaIsAvailable(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-ready-'.bin2hex(random_bytes(4));
        mkdir($shareDir);
        $connection = $this->createConnection();
        $connection->executeStatement('CREATE TABLE aoc_day (id INTEGER PRIMARY KEY)');

        try {
            $response = (new HealthController($shareDir, $connection))->ready();

            self::assertSame(200, $response->getStatusCode());
            self::assertSame('{"status":"ok"}', $response->getContent());
        } finally {
            $connection->close();
            rmdir($shareDir);
        }
    }

    public function testReadyReturnsUnavailableWhenDatabaseSchemaIsMissing(): void
    {
        $shareDir = sys_get_temp_dir().'/aoc-ready-'.bin2hex(random_bytes(4));
        mkdir($shareDir);
        $connection = $this->createConnection();

        try {
            $response = (new HealthController($shareDir, $connection))->ready();

            self::assertSame(503, $response->getStatusCode());
            self::assertSame('{"status":"unavailable"}', $response->getContent());
        } finally {
            $connection->close();
            rmdir($shareDir);
        }
    }

    private function createConnection(): Connection
    {
        return DriverManager::getConnection([
            'driver' => 'pdo_sqlite',
            'memory' => true,
        ]);
    }
}
