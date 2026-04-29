<?php

namespace App\Application\Books\DTO;

final class SaveBookDTO
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        public readonly string $category,
        public readonly float $price,
        public readonly int $stock,
    ) {
    }
}
