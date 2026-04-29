<?php

namespace App\Application\Books\UseCases;

use App\Domain\Books\Repositories\BookRepositoryInterface;

final class ListBooksUseCase
{
    public function __construct(private readonly BookRepositoryInterface $books)
    {
    }

    public function execute(): array
    {
        return $this->books->all();
    }
}