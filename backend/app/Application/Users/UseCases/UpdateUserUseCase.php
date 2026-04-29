<?php

namespace App\Application\Users\UseCases;

use App\Application\Users\DTO\SaveUserDTO;
use App\Domain\Users\Repositories\UserRepositoryInterface;
use App\Domain\Users\Services\PasswordHasherInterface;

final class UpdateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(int $id, SaveUserDTO $dto): ?array
    {
        $payload = [
            'name' => $dto->name,
            'email' => $dto->email,
            'role' => $dto->role,
        ];

        if ($dto->password !== null && $dto->password !== '') {
            $payload['password'] = $this->passwordHasher->hash($dto->password);
        }

        return $this->users->update($id, $payload);
    }
}