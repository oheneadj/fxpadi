<?php

namespace App\Http\Controllers;

use App\Services\ExportServiceInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function transactions(Request $request, ExportServiceInterface $exportService): StreamedResponse
    {
        $filters = $request->only(['dateFrom', 'dateTo', 'typeFilter', 'assetFilter']);
        $csvContent = $exportService->exportTransactionsToCsv($filters);
        $filename = 'transactions_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function portfolioPdf(ExportServiceInterface $exportService)
    {
        $pdfContent = $exportService->exportPortfolioSnapshot();
        $filename = 'portfolio_snapshot_' . now()->format('Y-m-d_H-i-s') . '.pdf';

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
