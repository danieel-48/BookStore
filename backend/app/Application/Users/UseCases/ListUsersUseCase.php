<?php

namespace App\Application\Users\UseCases;

use App\Domain\Users\Repositories\UserRepositoryInterface;

final class ListUsersUseCase
{
    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function execute(int $perPage = 15): array
    {
        return $this->users->paginate($perPage);
    }
}