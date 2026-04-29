<?php

namespace App\Application\Reports\DTO;

final class GenerateSalesReportDTO
{
    public function __construct(
        public readonly string $period,
        public readonly ?int $clientId,
        public readonly ?int $bookId,
        public readonly ?int $userId,
        public readonly ?string $date,
    ) {
    }
}