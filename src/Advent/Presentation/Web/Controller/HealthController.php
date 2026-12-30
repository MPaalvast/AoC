<?php

declare(strict_types=1);

namespace App\Advent\Presentation\Web\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class HealthController
{
    public function __construct(
        private string $shareDir,
        private Connection $connection,
    ) {
    }

    #[Route('/healthz', name: 'app_health', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        if (!$this->isShareDirectoryWritable()) {
            return $this->unavailable();
        }

        return new JsonResponse(['status' => 'ok']);
    }

    #[Route('/readyz', name: 'app_ready', methods: ['GET'])]
    public function ready(): JsonResponse
    {
        if (!$this->isShareDirectoryWritable()) {
            return $this->unavailable();
        }

        try {
            $this->connection->fetchOne('SELECT 1 FROM aoc_day LIMIT 1');
        } catch (\Throwable) {
            return $this->unavailable();
        }

        return new JsonResponse(['status' => 'ok']);
    }

    private function isShareDirectoryWritable(): bool
    {
        return is_dir($this->shareDir) && is_writable($this->shareDir);
    }

    private function unavailable(): JsonResponse
    {
        return new JsonResponse(
            ['status' => 'unavailable'],
            Response::HTTP_SERVICE_UNAVAILABLE,
        );
    }
}
