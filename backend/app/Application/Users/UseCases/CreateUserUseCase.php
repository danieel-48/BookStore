<?php

namespace App\Application\Users\UseCases;

use App\Application\Users\DTO\SaveUserDTO;
use App\Domain\Users\Repositories\UserRepositoryInterface;
use App\Domain\Users\Services\PasswordHasherInterface;

final class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(SaveUserDTO $dto): array
    {
        return $this->users->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $this->passwordHasher->hash($dto->password ?? 'secret123'),
            'role' => $dto->role,
        ]);
    }
}