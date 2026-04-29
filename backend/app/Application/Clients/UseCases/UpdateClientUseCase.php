<?php

namespace App\Application\Clients\UseCases;

use App\Application\Clients\DTO\SaveClientDTO;
use App\Domain\Clients\Repositories\ClientRepositoryInterface;

final class UpdateClientUseCase
{
    public function __construct(private readonly ClientRepositoryInterface $clients)
    {
    }

    public function execute(int $id, SaveClientDTO $dto): ?array
    {
        return $this->clients->update($id, [
            'name' => $dto->name,
            'email' => $dto->email,
            'phone' => $dto->phone,
        ]);
    }
}