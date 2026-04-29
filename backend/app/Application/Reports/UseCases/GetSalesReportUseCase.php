<?php

namespace App\Application\Reports\UseCases;

use App\Application\Reports\DTO\GenerateSalesReportDTO;
use App\Domain\Reports\Repositories\ReportRepositoryInterface;

final class GetSalesReportUseCase
{
    public function __construct(private readonly ReportRepositoryInterface $reports)
    {
    }

    public function execute(GenerateSalesReportDTO $filter): array
    {
        return $this->reports->salesSummary($filter->period, [
            'client_id' => $filter->clientId,
            'book_id' => $filter->bookId,
            'user_id' => $filter->userId,
            'date' => $filter->date,
        ]);
    }
}
