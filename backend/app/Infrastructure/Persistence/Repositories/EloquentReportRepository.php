<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Reports\Repositories\ReportRepositoryInterface;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final class EloquentReportRepository implements ReportRepositoryInterface
{
    public function salesSummary(string $period, array $filters): array
    {
        $dateExpression = match ($period) {
            'daily' => 'DATE(sold_at)',
            'monthly' => "DATE_FORMAT(sold_at, '%Y-%m')",
            'yearly' => 'YEAR(sold_at)',
            default => throw new InvalidArgumentException('Invalid period.'),
        };

        $baseQuery = Sale::query()->with(['client', 'user', 'items.book'])->reorder();

        if ($filters['client_id']) {
            $baseQuery->where('client_id', $filters['client_id']);
        }

        if ($filters['user_id']) {
            $baseQuery->where('user_id', $filters['user_id']);
        }

        if ($filters['book_id']) {
            $baseQuery->whereHas('items', fn ($q) => $q->where('book_id', $filters['book_id']));
        }

        if ($filters['date']) {
            $baseQuery->whereDate('sold_at', $filters['date']);
        }

        $summary = (clone $baseQuery)
            ->selectRaw("{$dateExpression} as period")
            ->selectRaw('COUNT(*) as sales_count')
            ->selectRaw('SUM(total) as total_amount')
            ->groupBy(DB::raw($dateExpression))
            ->orderBy('period')
            ->get()
            ->toArray();

        $sales = (clone $baseQuery)->latest('sold_at')->get()->toArray();

        return [
            'summary' => $summary,
            'sales' => $sales,
        ];
    }
}
