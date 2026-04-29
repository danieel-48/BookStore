<?php

namespace App\Application\Sales\DTO;

use App\Application\Clients\DTO\ClientResponseDTO;
use App\Application\Users\DTO\UserResponseDTO;

final class SaleResponseDTO
{
    /** @param array<int, SaleItemResponseDTO> $items */
    public function __construct(
        public readonly int $id,
        public readonly string $saleNumber,
        public readonly string $billNumber,
        public readonly float $total,
        public readonly string $soldAt,
        public readonly ClientResponseDTO $client,
        public readonly UserResponseDTO $user,
        public readonly array $items,
    ) {
    }

    public static function fromArray(array $sale): self
    {
        $id = (int) ($sale['id'] ?? $sale['id_sale']);
        $soldAt = (string) ($sale['sold_at'] ?? $sale['date']);
        $datePart = date('Ymd', strtotime($soldAt));

        return new self(
            id: $id,
            saleNumber: (string) ($sale['sale_number'] ?? sprintf('SALE-%d-%s', $id, $datePart)),
            billNumber: (string) ($sale['bill_number'] ?? sprintf('BILL-%d-%s', $id, $datePart)),
            total: (float) $sale['total'],
            soldAt: $soldAt,
            client: ClientResponseDTO::fromArray($sale['client']),
            user: UserResponseDTO::fromArray($sale['user']),
            items: array_map(
                fn (array $item): SaleItemResponseDTO => SaleItemResponseDTO::fromArray($item),
                $sale['items'] ?? [],
            ),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'sale_number' => $this->saleNumber,
            'bill_number' => $this->billNumber,
            'total' => $this->total,
            'sold_at' => $this->soldAt,
            'client' => $this->client->toArray(),
            'user' => $this->user->toArray(),
            'items' => array_map(
                fn (SaleItemResponseDTO $item): array => $item->toArray(),
                $this->items,
            ),
        ];
    }
}
