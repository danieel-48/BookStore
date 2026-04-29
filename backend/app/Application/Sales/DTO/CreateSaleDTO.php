<?php

namespace App\Application\Sales\DTO;

final class CreateSaleDTO
{
    /** @param array<int, array{book_id:int, quantity:int}> $items */
    public function __construct(
        public readonly int $clientId,
        public readonly array $items,
    ) {
    }
}
