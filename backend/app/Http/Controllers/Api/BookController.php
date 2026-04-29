<?php

namespace App\Http\Controllers\Api;

use App\Application\Books\DTO\BookResponseDTO;
use App\Application\Books\DTO\SaveBookDTO;
use App\Application\Books\UseCases\CreateBookUseCase;
use App\Application\Books\UseCases\DeleteBookUseCase;
use App\Application\Books\UseCases\ListBooksUseCase;
use App\Application\Books\UseCases\ShowBookUseCase;
use App\Application\Books\UseCases\UpdateBookUseCase;
use App\Http\Requests\Books\BookRequest;
use Illuminate\Http\JsonResponse;

class BookController extends ApiController
{
    public function __construct(
        private readonly ListBooksUseCase $listBooks,
        private readonly ShowBookUseCase $showBook,
        private readonly CreateBookUseCase $createBook,
        private readonly UpdateBookUseCase $updateBook,
        private readonly DeleteBookUseCase $deleteBook,
    ) {
    }

    public function index(): JsonResponse
    {
        return $this->success('Books retrieved successfully.', array_map(
            fn (array $book): array => BookResponseDTO::fromArray($book)->toArray(),
            $this->listBooks->execute(),
        ));
    }

    public function store(BookRequest $request): JsonResponse
    {
        $dto = new SaveBookDTO(
            title: $request->string('title')->toString(),
            author: $request->string('author')->toString(),
            category: $request->string('category')->toString(),
            price: (float) $request->input('price'),
            stock: (int) $request->input('stock'),
        );

        return $this->success('Book created successfully.', BookResponseDTO::fromArray($this->createBook->execute($dto))->toArray(), 201);
    }

    public function show(int $book): JsonResponse
    {
        $found = $this->showBook->execute($book);

        if (! $found) {
            return $this->error('Book not found.', 404);
        }

        return $this->success('Book retrieved successfully.', BookResponseDTO::fromArray($found)->toArray());
    }

    public function update(BookRequest $request, int $book): JsonResponse
    {
        $dto = new SaveBookDTO(
            title: $request->string('title')->toString(),
            author: $request->string('author')->toString(),
            category: $request->string('category')->toString(),
            price: (float) $request->input('price'),
            stock: (int) $request->input('stock'),
        );

        $updated = $this->updateBook->execute($book, $dto);

        if (! $updated) {
            return $this->error('Book not found.', 404);
        }

        return $this->success('Book updated successfully.', BookResponseDTO::fromArray($updated)->toArray());
    }

    public function destroy(int $book): JsonResponse
    {
        if (! $this->deleteBook->execute($book)) {
            return $this->error('Book not found.', 404);
        }

        return $this->success('Book deleted successfully.');
    }
}
