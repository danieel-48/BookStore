<?php

namespace App\Domain\Sales\Repositories;

interface SaleRepositoryInterface
{
    /** @param array{client_id:?int,book_id:?int,user_id:?int,date:?string} $filters */
    public function list(array $filters): array;

    /** @param array{client_id:int,items:array<int,array{book_id:int,quantity:int}>} $payload */
    public function createSale(array $payload, int $userId): array;

    public function findById(int $id): ?array;
}
