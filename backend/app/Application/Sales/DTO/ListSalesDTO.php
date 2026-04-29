<?php

namespace App\Application\Sales\DTO;

final class ListSalesDTO
{
    public function __construct(
        public readonly ?int $clientId,
        public readonly ?int $bookId,
        public readonly ?int $userId,
        public readonly ?string $date,
    ) {
    }
}