<?php

namespace App\Advent\Infrastructure\Solution\Year2026\Day07\ValueObject;

final class Location
{
    public function __construct(
        public string $name,
        public string $action,
        public bool $solved = false,
        public ?int $x = null,
        public ?int $y = null,
        public ?string $valueFromLocation = null,
        public ?string $valueFromLeft = null,
        public ?string $valueFromRight = null,
        public ?string $valueBetweenLeft = null,
        public ?string $valueBetweenRight = null,
    )
    {
    }

    /**
     * @param bool $solved
     */
    public function setSolved(bool $solved): void
    {
        $this->solved = $solved;
    }

    /**
     * @return bool
     */
    public function isSolved(): bool
    {
        return $this->solved;
    }

    /**
     * @param int $x
     */
    public function setX(int $x): void
    {
        $this->x = $x;
    }

    public function getX(): ?int
    {
        return $this->x;
    }

    /**
     * @param int $y
     */
    public function setY(int $y): void
    {
        $this->y = $y;
    }

    public function getY(): ?int
    {
        return $this->y;
    }
}
