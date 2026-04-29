<?php

namespace App\Http\Controllers\Api;

use App\Application\Sales\DTO\CreateSaleDTO;
use App\Application\Sales\DTO\ListSalesDTO;
use App\Application\Sales\DTO\SaleResponseDTO;
use App\Application\Sales\UseCases\CreateSaleUseCase;
use App\Application\Sales\UseCases\ListSalesUseCase;
use App\Application\Sales\UseCases\ShowSaleUseCase;
use App\Http\Requests\Sales\CreateSaleRequest;
use App\Http\Requests\Sales\SalesListRequest;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class SaleController extends ApiController
{
    public function __construct(
        private readonly CreateSaleUseCase $createSale,
        private readonly ListSalesUseCase $listSales,
        private readonly ShowSaleUseCase $showSale,
    ) {
    }

    public function index(SalesListRequest $request): JsonResponse
    {
        $sales = $this->listSales->execute(new ListSalesDTO(
            clientId: $request->integer('client_id') ?: null,
            bookId: $request->integer('book_id') ?: null,
            userId: $request->integer('user_id') ?: null,
            date: $request->input('date'),
        ));

        return $this->success('Sales retrieved successfully.', array_map(
            fn (array $sale): array => SaleResponseDTO::fromArray($sale)->toArray(),
            $sales,
        ));
    }

    public function store(CreateSaleRequest $request): JsonResponse
    {
        try {
            $dto = new CreateSaleDTO(
                clientId: (int) $request->input('client_id'),
                items: $request->input('items', []),
            );

            $sale = $this->createSale->execute($dto, (int) $request->user()->id);

            return $this->success('Sale created successfully.', SaleResponseDTO::fromArray($sale)->toArray(), 201);
        } catch (RuntimeException $exception) {
            parent::logInternalError($exception, [
                'context' => 'sale_store',
                'client_id' => (int) $request->input('client_id'),
                'user_id' => $request->user()?->id,
                'items_count' => count($request->input('items', [])),
            ]);

            return $this->error($exception->getMessage(), 422);
        }
    }

    public function show(int $sale): JsonResponse
    {
        $found = $this->showSale->execute($sale);

        if (! $found) {
            return $this->error('Sale not found.', 404);
        }

        return $this->success('Sale retrieved successfully.', SaleResponseDTO::fromArray($found)->toArray());
    }
}
