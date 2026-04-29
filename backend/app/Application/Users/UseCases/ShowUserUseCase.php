<?php

namespace App\Application\Users\UseCases;

use App\Domain\Users\Repositories\UserRepositoryInterface;

final class ShowUserUseCase
{
    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function execute(int $id): ?array
    {
        return $this->users->findById($id);
    }
}