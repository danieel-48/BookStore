<?php

namespace App\Application\Books\DTO;

final class BookResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $author,
        public readonly ?string $category,
        public readonly float $price,
        public readonly int $stock,
    ) {
    }

    public static function fromArray(array $book): self
    {
        return new self(
            id: (int) ($book['id'] ?? $book['id_book']),
            title: (string) $book['title'],
            author: isset($book['author']) ? (string) $book['author'] : null,
            category: isset($book['category']) ? (string) $book['category'] : null,
            price: (float) $book['price'],
            stock: (int) $book['stock'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'category' => $this->category,
            'price' => $this->price,
            'stock' => $this->stock,
        ];
    }
}
