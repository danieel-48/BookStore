<?php

namespace App\Application\Reports\DTO;

use App\Application\Sales\DTO\SaleResponseDTO;

final class ReportResponseDTO
{
    /** @param array<int, ReportSummaryResponseDTO> $summary @param array<int, SaleResponseDTO> $sales */
    public function __construct(
        public readonly array $summary,
        public readonly array $sales,
    ) {
    }

    public static function fromArray(array $report): self
    {
        return new self(
            summary: array_map(
                fn (array $item): ReportSummaryResponseDTO => ReportSummaryResponseDTO::fromArray($item),
                $report['summary'] ?? [],
            ),
            sales: array_map(
                fn (array $item): SaleResponseDTO => SaleResponseDTO::fromArray($item),
                $report['sales'] ?? [],
            ),
        );
    }

    public function toArray(): array
    {
        return [
            'summary' => array_map(
                fn (ReportSummaryResponseDTO $item): array => $item->toArray(),
                $this->summary,
            ),
            'sales' => array_map(
                fn (SaleResponseDTO $item): array => $item->toArray(),
                $this->sales,
            ),
        ];
    }
}
