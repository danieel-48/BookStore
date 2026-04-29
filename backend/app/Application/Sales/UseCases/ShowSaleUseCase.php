<?php

namespace App\Application\Sales\UseCases;

use App\Domain\Sales\Repositories\SaleRepositoryInterface;

final class ShowSaleUseCase
{
    public function __construct(private readonly SaleRepositoryInterface $sales)
    {
    }

    public function execute(int $id): ?array
    {
        return $this->sales->findById($id);
    }
}