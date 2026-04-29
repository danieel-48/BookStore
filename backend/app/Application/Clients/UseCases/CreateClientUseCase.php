<?php

namespace App\Application\Clients\UseCases;

use App\Application\Clients\DTO\SaveClientDTO;
use App\Domain\Clients\Repositories\ClientRepositoryInterface;

final class CreateClientUseCase
{
    public function __construct(private readonly ClientRepositoryInterface $clients)
    {
    }

    public function execute(SaveClientDTO $dto): array
    {
        return $this->clients->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'phone' => $dto->phone,
        ]);
    }
}