<?php

namespace App\Application\Books\UseCases;

use App\Application\Books\DTO\SaveBookDTO;
use App\Domain\Books\Repositories\BookRepositoryInterface;

final class CreateBookUseCase
{
    public function __construct(private readonly BookRepositoryInterface $books)
    {
    }

    public function execute(SaveBookDTO $dto): array
    {
        return $this->books->create([
            'title' => $dto->title,
            'author' => $dto->author,
            'category' => $dto->category,
            'price' => $dto->price,
            'stock' => $dto->stock,
        ]);
    }
}