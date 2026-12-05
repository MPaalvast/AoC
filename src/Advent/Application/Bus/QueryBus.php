<?php

declare(strict_types=1);

namespace App\Advent\Application\Bus;

interface QueryBus
{
    public function dispatch(object $query): mixed;
}
