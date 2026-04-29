<?php

namespace App\Application\Books\UseCases;

use App\Domain\Books\Repositories\BookRepositoryInterface;

final class DeleteBookUseCase
{
    public function __construct(private readonly BookRepositoryInterface $books)
    {
    }

    public function execute(int $id): bool
    {
        return $this->books->delete($id);
    }
}