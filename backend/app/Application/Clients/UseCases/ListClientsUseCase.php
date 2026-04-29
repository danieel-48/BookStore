<?php

namespace App\Application\Clients\UseCases;

use App\Domain\Clients\Repositories\ClientRepositoryInterface;

final class ListClientsUseCase
{
    public function __construct(private readonly ClientRepositoryInterface $clients)
    {
    }

    public function execute(): array
    {
        return $this->clients->all();
    }
}