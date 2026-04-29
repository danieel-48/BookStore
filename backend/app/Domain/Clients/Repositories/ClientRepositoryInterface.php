<?php

namespace App\Domain\Clients\Repositories;

interface ClientRepositoryInterface
{
    public function all(): array;

    public function findById(int $id): ?array;

    public function create(array $data): array;

    public function update(int $id, array $data): ?array;

    public function delete(int $id): bool;
}
