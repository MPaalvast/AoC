<?php

declare(strict_types=1);

namespace App\Advent\Application\Bus;

use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final readonly class SymfonyQueryBus implements QueryBus
{
    public function __construct(private MessageBusInterface $queryBus)
    {
    }

    public function dispatch(object $query): mixed
    {
        $envelope = $this->queryBus->dispatch($query);
        return $envelope->last(HandledStamp::class)?->getResult();
    }
}
