<?php

namespace App\Application\Clients\UseCases;

use App\Domain\Clients\Repositories\ClientRepositoryInterface;

final class DeleteClientUseCase
{
    public function __construct(private readonly ClientRepositoryInterface $clients)
    {
    }

    public function execute(int $id): bool
    {
        return $this->clients->delete($id);
    }
}