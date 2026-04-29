<?php

namespace App\Application\Books\UseCases;

use App\Domain\Books\Repositories\BookRepositoryInterface;

final class ShowBookUseCase
{
    public function __construct(private readonly BookRepositoryInterface $books)
    {
    }

    public function execute(int $id): ?array
    {
        return $this->books->findById($id);
    }
}