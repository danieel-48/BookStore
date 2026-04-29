<?php

namespace App\Application\Sales\UseCases;

use App\Application\Sales\DTO\ListSalesDTO;
use App\Domain\Sales\Repositories\SaleRepositoryInterface;

final class ListSalesUseCase
{
    public function __construct(private readonly SaleRepositoryInterface $sales)
    {
    }

    public function execute(ListSalesDTO $filters): array
    {
        return $this->sales->list([
            'client_id' => $filters->clientId,
            'book_id' => $filters->bookId,
            'user_id' => $filters->userId,
            'date' => $filters->date,
        ]);
    }
}
