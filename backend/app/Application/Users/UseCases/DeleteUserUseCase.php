<?php

namespace App\Application\Users\UseCases;

use App\Domain\Users\Repositories\UserRepositoryInterface;

final class DeleteUserUseCase
{
    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function execute(int $id): bool
    {
        return $this->users->delete($id);
    }
}