<?php

namespace App\Application\Sales\UseCases;

use App\Application\Sales\DTO\CreateSaleDTO;
use App\Domain\Sales\Repositories\SaleRepositoryInterface;

final class CreateSaleUseCase
{
    public function __construct(private readonly SaleRepositoryInterface $sales)
    {
    }

    public function execute(CreateSaleDTO $dto, int $userId): array
    {
        return $this->sales->createSale([
            'client_id' => $dto->clientId,
            'items' => $dto->items,
        ], $userId);
    }
}
