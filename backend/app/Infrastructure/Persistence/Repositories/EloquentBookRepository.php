<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Books\Repositories\BookRepositoryInterface;
use App\Models\Book;

final class EloquentBookRepository implements BookRepositoryInterface
{
    public function all(): array
    {
        return Book::query()->latest()->get()->toArray();
    }

    public function findById(int $id): ?array
    {
        return Book::query()->find($id)?->toArray();
    }

    public function create(array $data): array
    {
        return Book::query()->create($data)->toArray();
    }

    public function update(int $id, array $data): ?array
    {
        $book = Book::query()->find($id);

        if (! $book) {
            return null;
        }

        $book->update($data);

        return $book->fresh()?->toArray();
    }

    public function delete(int $id): bool
    {
        return (bool) Book::query()->whereKey($id)->delete();
    }
}
