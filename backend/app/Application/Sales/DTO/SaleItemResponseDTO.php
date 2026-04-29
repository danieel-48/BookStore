<?php

namespace App\Application\Sales\DTO;

use App\Application\Books\DTO\BookResponseDTO;

final class SaleItemResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $quantity,
        public readonly float $unitPrice,
        public readonly float $lineTotal,
        public readonly BookResponseDTO $book,
    ) {
    }

    public static function fromArray(array $item): self
    {
        $quantity = (int) $item['quantity'];
        $lineTotal = (float) ($item['line_total'] ?? $item['total']);

        return new self(
            id: (int) ($item['id'] ?? $item['id_detail']),
            quantity: $quantity,
            unitPrice: (float) ($item['unit_price'] ?? ($quantity > 0 ? $lineTotal / $quantity : 0)),
            lineTotal: $lineTotal,
            book: BookResponseDTO::fromArray($item['book']),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'unit_price' => $this->unitPrice,
            'line_total' => $this->lineTotal,
            'book' => $this->book->toArray(),
        ];
    }
}
