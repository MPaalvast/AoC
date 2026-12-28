<?php

declare(strict_types=1);

namespace App\Advent\Presentation\Web\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class HealthController
{
    public function __construct(
        private string $shareDir
    ) {
    }

    #[Route('/healthz', name: 'app_health', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        if (!is_dir($this->shareDir) || !is_writable($this->shareDir)) {
            return new JsonResponse(
                ['status' => 'unavailable'],
                Response::HTTP_SERVICE_UNAVAILABLE
            );
        }

        return new JsonResponse(['status' => 'ok']);
    }
}
