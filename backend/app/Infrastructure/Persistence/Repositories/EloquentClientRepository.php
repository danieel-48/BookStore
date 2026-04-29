<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Clients\Repositories\ClientRepositoryInterface;
use App\Models\Client;

final class EloquentClientRepository implements ClientRepositoryInterface
{
    public function all(): array
    {
        return Client::query()->latest()->get()->toArray();
    }

    public function findById(int $id): ?array
    {
        return Client::query()->find($id)?->toArray();
    }

    public function create(array $data): array
    {
        return Client::query()->create($data)->toArray();
    }

    public function update(int $id, array $data): ?array
    {
        $client = Client::query()->find($id);

        if (! $client) {
            return null;
        }

        $client->update($data);

        return $client->fresh()?->toArray();
    }

    public function delete(int $id): bool
    {
        return (bool) Client::query()->whereKey($id)->delete();
    }
}
