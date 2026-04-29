<?php

namespace App\Domain\Users\Repositories;

interface UserRepositoryInterface
{
    public function paginate(int $perPage = 15): array;

    public function findById(int $id): ?array;

    public function findByEmail(string $email): ?array;

    public function create(array $data): array;

    public function update(int $id, array $data): ?array;

    public function delete(int $id): bool;
}
