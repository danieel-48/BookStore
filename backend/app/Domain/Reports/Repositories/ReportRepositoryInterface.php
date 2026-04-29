<?php

namespace App\Domain\Reports\Repositories;

interface ReportRepositoryInterface
{
    /** @param array{client_id:?int,book_id:?int,user_id:?int,date:?string} $filters */
    public function salesSummary(string $period, array $filters): array;
}
