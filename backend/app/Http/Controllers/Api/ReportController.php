<?php

namespace App\Http\Controllers\Api;

use App\Application\Reports\DTO\GenerateSalesReportDTO;
use App\Application\Reports\DTO\ReportResponseDTO;
use App\Application\Reports\UseCases\GetSalesReportUseCase;
use App\Http\Requests\Reports\ReportFilterRequest;
use App\Http\Requests\Reports\ReportRequest;
use Illuminate\Http\JsonResponse;

class ReportController extends ApiController
{
    public function __construct(private readonly GetSalesReportUseCase $useCase)
    {
    }

    public function index(ReportRequest $request): JsonResponse
    {
        return $this->makeReportResponse(
            period: $request->string('period')->toString(),
            clientId: $request->integer('client_id') ?: null,
            bookId: $request->integer('book_id') ?: null,
            userId: $request->integer('user_id') ?: null,
            date: $request->input('date'),
        );
    }

    public function daily(ReportFilterRequest $request): JsonResponse
    {
        return $this->makeReportResponse(
            period: 'daily',
            clientId: $request->integer('client_id') ?: null,
            bookId: $request->integer('book_id') ?: null,
            userId: $request->integer('user_id') ?: null,
            date: $request->input('date'),
        );
    }

    public function monthly(ReportFilterRequest $request): JsonResponse
    {
        return $this->makeReportResponse(
            period: 'monthly',
            clientId: $request->integer('client_id') ?: null,
            bookId: $request->integer('book_id') ?: null,
            userId: $request->integer('user_id') ?: null,
            date: $request->input('date'),
        );
    }

    public function yearly(ReportFilterRequest $request): JsonResponse
    {
        return $this->makeReportResponse(
            period: 'yearly',
            clientId: $request->integer('client_id') ?: null,
            bookId: $request->integer('book_id') ?: null,
            userId: $request->integer('user_id') ?: null,
            date: $request->input('date'),
        );
    }

    private function makeReportResponse(
        string $period,
        ?int $clientId,
        ?int $bookId,
        ?int $userId,
        ?string $date,
    ): JsonResponse {
        $dto = new GenerateSalesReportDTO(
            period: $period,
            clientId: $clientId,
            bookId: $bookId,
            userId: $userId,
            date: $date,
        );

        $data = $this->useCase->execute($dto);

        return $this->success('Report generated successfully.', ReportResponseDTO::fromArray($data)->toArray());
    }
}
