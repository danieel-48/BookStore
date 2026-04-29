<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Sales\Repositories\SaleRepositoryInterface;
use App\Models\Book;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class EloquentSaleRepository implements SaleRepositoryInterface
{
    public function list(array $filters): array
    {
        $query = Sale::query()->with(['client', 'user', 'items.book']);

        if ($filters['client_id']) {
            $query->where('client_id', $filters['client_id']);
        }

        if ($filters['user_id']) {
            $query->where('user_id', $filters['user_id']);
        }

        if ($filters['book_id']) {
            $query->whereHas('items', fn ($q) => $q->where('book_id', $filters['book_id']));
        }

        if ($filters['date']) {
            $query->whereDate('sold_at', $filters['date']);
        }

        return $query->latest('sold_at')->get()->toArray();
    }

    public function createSale(array $payload, int $userId): array
    {
        return DB::transaction(function () use ($payload, $userId): array {
            $items = $payload['items'];
            $bookIds = array_unique(array_map(fn (array $item) => (int) $item['book_id'], $items));
            $books = Book::query()->whereIn('id', $bookIds)->lockForUpdate()->get()->keyBy('id');

            $total = 0;
            $itemsPayload = [];

            foreach ($items as $item) {
                $bookId = (int) $item['book_id'];
                $quantity = (int) $item['quantity'];
                $book = $books->get($bookId);

                if (! $book) {
                    throw new RuntimeException("Book {$bookId} not found.");
                }

                if ($quantity <= 0) {
                    throw new RuntimeException("Invalid quantity for book {$bookId}.");
                }

                if ($book->stock < $quantity) {
                    throw new RuntimeException("Insufficient stock for {$book->title}.");
                }

                $unitPrice = (float) $book->price;
                $lineTotal = $unitPrice * $quantity;

                $total += $lineTotal;

                $itemsPayload[] = [
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $sale = Sale::query()->create([
                'client_id' => $payload['client_id'],
                'user_id' => $userId,
                'total' => round($total, 2),
                'sold_at' => now(),
            ]);

            foreach ($itemsPayload as $payload) {
                $sale->items()->create($payload);
                Book::query()->whereKey($payload['book_id'])->decrement('stock', $payload['quantity']);
            }

            return $sale->load(['client', 'user', 'items.book'])->toArray();
        });
    }

    public function findById(int $id): ?array
    {
        return Sale::query()->with(['client', 'user', 'items.book'])->find($id)?->toArray();
    }
}
