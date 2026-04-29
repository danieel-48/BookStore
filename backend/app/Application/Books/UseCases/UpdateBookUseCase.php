<?php

namespace App\Application\Books\UseCases;

use App\Application\Books\DTO\SaveBookDTO;
use App\Domain\Books\Repositories\BookRepositoryInterface;

final class UpdateBookUseCase
{
    public function __construct(private readonly BookRepositoryInterface $books)
    {
    }

    public function execute(int $id, SaveBookDTO $dto): ?array
    {
        return $this->books->update($id, [
            'title' => $dto->title,
            'author' => $dto->author,
            'category' => $dto->category,
            'price' => $dto->price,
            'stock' => $dto->stock,
        ]);
    }
}