<?php

namespace App\Application\Clients\UseCases;

use App\Domain\Clients\Repositories\ClientRepositoryInterface;

final class ShowClientUseCase
{
    public function __construct(private readonly ClientRepositoryInterface $clients)
    {
    }

    public function execute(int $id): ?array
    {
        return $this->clients->findById($id);
    }
}