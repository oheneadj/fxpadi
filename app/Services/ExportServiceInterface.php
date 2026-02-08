<?php

namespace App\Services;

interface ExportServiceInterface
{
    /**
     * Export transactions to CSV.
     *
     * @param array $filters
     * @return string CSV content
     */
    public function exportTransactionsToCsv(array $filters = []): string;

    /**
     * Export portfolio snapshot to PDF (logic skeleton).
     *
     * @return string
     */
    public function exportPortfolioSnapshot(): string;
}
