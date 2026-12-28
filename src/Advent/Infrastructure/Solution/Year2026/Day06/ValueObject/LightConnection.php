<?php

namespace App\Advent\Infrastructure\Solution\Year2026\Day06\ValueObject;

final class LightConnection
{
    /** @var array<string, self> */
    private array $neighbours = [];

    public function __construct(
        public readonly string $pointName,
    ) {
    }

    public function addNeighbour(self $connection): void
    {
        if (!isset($this->neighbours[$connection->pointName])) {
            $this->neighbours[$connection->pointName] = $connection;
            $connection->addNeighbour($this);
        }
    }

    /**
     * @return array<string, self>
     */
    public function neighbours(): array
    {
        return $this->neighbours;
    }
}
