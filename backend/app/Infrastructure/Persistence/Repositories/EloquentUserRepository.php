<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Users\Repositories\UserRepositoryInterface;
use App\Models\User;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function paginate(int $perPage = 15): array
    {
        return User::query()->paginate($perPage)->toArray();
    }

    public function findById(int $id): ?array
    {
        return User::query()->find($id)?->toArray();
    }

    public function findByEmail(string $email): ?array
    {
        return User::query()->where('email', $email)->first()?->toArray();
    }

    public function create(array $data): array
    {
        return User::query()->create($data)->toArray();
    }

    public function update(int $id, array $data): ?array
    {
        $user = User::query()->find($id);

        if (! $user) {
            return null;
        }

        $user->update($data);

        return $user->fresh()?->toArray();
    }

    public function delete(int $id): bool
    {
        return (bool) User::query()->whereKey($id)->delete();
    }
}
