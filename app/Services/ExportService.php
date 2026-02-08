<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class ExportService implements ExportServiceInterface
{
    public function exportTransactionsToCsv(array $filters = []): string
    {
        $query = Transaction::where('user_id', auth()->id())
            ->with(['asset', 'location'])
            ->orderBy('transaction_date', 'desc');

        if (!empty($filters['dateFrom'])) {
            $query->whereDate('transaction_date', '>=', $filters['dateFrom']);
        }
        
        if (!empty($filters['dateTo'])) {
            $query->whereDate('transaction_date', '<=', $filters['dateTo']);
        }
        
        if (!empty($filters['typeFilter'])) {
            $query->where('type', $filters['typeFilter']);
        }
        
        if (!empty($filters['assetFilter'])) {
            $query->where('asset_id', $filters['assetFilter']);
        }

        $transactions = $query->get();

        $handle = fopen('php://temp', 'r+');
        
        // Header
        fputcsv($handle, [
            'Date',
            'Asset Symbol',
            'Asset Name',
            'Type',
            'Location',
            'Quantity',
            'Price per Unit (USD)',
            'Fee (USD)',
            'Total (USD)',
            'Notes'
        ]);

        foreach ($transactions as $transaction) {
            fputcsv($handle, [
                $transaction->transaction_date->format('Y-m-d H:i:s'),
                $transaction->asset->symbol,
                $transaction->asset->name,
                ucfirst($transaction->type->value),
                $transaction->location->name,
                $transaction->quantity,
                $transaction->price_per_unit,
                $transaction->fee,
                $transaction->total_cost,
                $transaction->notes
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return $content;
    }

    public function exportPortfolioSnapshot(): string
    {
        $calculator = app(\App\Services\PortfolioCalculatorInterface::class);
        $holdings = \App\Models\Holding::where('user_id', auth()->id())
            ->with(['asset', 'location'])
            ->get();
        
        $totalValue = $calculator->getTotalValue();
        $totalInvested = $holdings->sum('total_invested');
        $totalPnl = $totalValue - $totalInvested;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.portfolio-pdf', [
            'totalValue' => $totalValue,
            'totalPnl' => $totalPnl,
            'holdings' => $holdings
        ]);

        return $pdf->output();
    }
}
