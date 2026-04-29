<?php

namespace App\Application\Reports\DTO;

final class ReportSummaryResponseDTO
{
    public function __construct(
        public readonly string $period,
        public readonly int $salesCount,
        public readonly float $totalAmount,
    ) {
    }

    public static function fromArray(array $summary): self
    {
        return new self(
            period: (string) $summary['period'],
            salesCount: (int) $summary['sales_count'],
            totalAmount: (float) $summary['total_amount'],
        );
    }

    public function toArray(): array
    {
        return [
            'period' => $this->period,
            'sales_count' => $this->salesCount,
            'total_amount' => $this->totalAmount,
        ];
    }
}
