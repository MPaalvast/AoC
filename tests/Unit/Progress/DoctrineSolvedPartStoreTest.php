<?php

declare(strict_types=1);

namespace App\Tests\Unit\Progress;

use App\Advent\Infrastructure\Progress\DoctrineSolvedPartStore;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\TestCase;

final class DoctrineSolvedPartStoreTest extends TestCase
{
    public function testMarkSolvedAndMarkOpenArePersistedForEachPart(): void
    {
        [$entityManager, $databasePath] = $this->createEntityManager();

        try {
            $store = new DoctrineSolvedPartStore($entityManager);

            self::assertFalse($store->isSolved(2026, 1, 1));

            $store->markSolved(2026, 1, 1);
            $store->markSolved(2026, 1, 1);

            self::assertTrue($store->isSolved(2026, 1, 1));
            self::assertFalse($store->isSolved(2026, 1, 2));
            self::assertFalse($store->isSolved(2026, 2, 1));

            $store->markSolved(2026, 1, 2);
            self::assertTrue($store->isSolved(2026, 1, 2));

            $store->markOpen(2026, 1, 1);
            self::assertFalse($store->isSolved(2026, 1, 1));
            self::assertTrue($store->isSolved(2026, 1, 2));
        } finally {
            $entityManager->getConnection()->close();
            @unlink($databasePath);
        }
    }

    public function testSolvedStatusIsSharedAcrossIndependentInstances(): void
    {
        [$firstEntityManager, $databasePath] = $this->createEntityManager();
        $secondEntityManager = $this->createSecondEntityManager($databasePath);

        try {
            $firstStore = new DoctrineSolvedPartStore($firstEntityManager);
            $secondStore = new DoctrineSolvedPartStore($secondEntityManager);

            $firstStore->markSolved(2026, 6, 1);

            self::assertTrue($secondStore->isSolved(2026, 6, 1));

            $secondStore->markSolved(2026, 6, 2);
            $secondStore->markOpen(2026, 6, 1);

            self::assertFalse($firstStore->isSolved(2026, 6, 1));
            self::assertTrue($firstStore->isSolved(2026, 6, 2));
        } finally {
            $firstEntityManager->getConnection()->close();
            $secondEntityManager->getConnection()->close();
            @unlink($databasePath);
        }
    }

    /**
     * @return array{EntityManager, string}
     */
    private function createEntityManager(): array
    {
        $databasePath = sys_get_temp_dir().'/aoc-doctrine-'.bin2hex(random_bytes(4)).'.sqlite';
        $entityManager = $this->createEntityManagerForPath($databasePath);

        $schemaTool = new SchemaTool($entityManager);
        $schemaTool->createSchema($entityManager->getMetadataFactory()->getAllMetadata());

        return [$entityManager, $databasePath];
    }

    private function createSecondEntityManager(string $databasePath): EntityManager
    {
        return $this->createEntityManagerForPath($databasePath);
    }

    private function createEntityManagerForPath(string $databasePath): EntityManager
    {
        $config = ORMSetup::createAttributeMetadataConfig(
            [dirname(__DIR__, 3).'/src/Entity'],
            true,
        );
        $config->enableNativeLazyObjects(true);
        $connection = DriverManager::getConnection([
            'driver' => 'pdo_sqlite',
            'path' => $databasePath,
        ], $config);

        return new EntityManager($connection, $config);
    }
}
