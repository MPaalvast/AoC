<?php

declare(strict_types=1);

namespace App\Advent\Application\Bus;

interface CommandBus
{
    public function dispatch(object $command): mixed;
}
