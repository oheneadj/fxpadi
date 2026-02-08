<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\PriceSnapshot;
use Illuminate\Support\Collection;

class CorrelationService
{
    /**
     * Calculate correlation matrix for a given set of assets.
     *
     * @param array $assetIds
     * @param int $days
     * @return array
     */
    public function getCorrelationMatrix(array $assetIds, int $days = 30): array
    {
        $matrix = [];
        $histories = [];

        // Pre-fetch histories
        foreach ($assetIds as $id) {
            $histories[$id] = PriceSnapshot::where('asset_id', $id)
                ->where('timestamp', '>=', now()->subDays($days))
                ->orderBy('timestamp', 'asc')
                ->get()
                ->mapWithKeys(function ($snapshot) {
                    // Ensure we have a Carbon instance or formatted string
                    $date = $snapshot->timestamp instanceof \Carbon\Carbon 
                        ? $snapshot->timestamp->format('Y-m-d')
                        : substr($snapshot->timestamp, 0, 10);
                        
                    return [$date => $snapshot->price];
                });
        }

        foreach ($assetIds as $id1) {
            foreach ($assetIds as $id2) {
                if ($id1 === $id2) {
                    $matrix[$id1][$id2] = 1.0;
                    continue;
                }
                
                // Avoid double calculation if matrix is symmetric
                if (isset($matrix[$id2][$id1])) {
                    $matrix[$id1][$id2] = $matrix[$id2][$id1];
                    continue;
                }

                $matrix[$id1][$id2] = $this->calculatePearsonCorrelation($histories[$id1], $histories[$id2]);
            }
        }

        return $matrix;
    }

    /**
     * Calculate Pearson Correlation Coefficient between two price series.
     *
     * @param Collection $series1
     * @param Collection $series2
     * @return float|null
     */
    private function calculatePearsonCorrelation(Collection $series1, Collection $series2): ?float
    {
        // Align data by date (intersection of keys)
        $commonDates = $series1->keys()->intersect($series2->keys());
        
        if ($commonDates->count() < 2) {
            return 0.0; // Not enough data
        }

        $data1 = $series1->only($commonDates)->values()->toArray();
        $data2 = $series2->only($commonDates)->values()->toArray();
        
        $n = count($data1);
        
        $sum1 = array_sum($data1);
        $sum2 = array_sum($data2);
        
        $sum1Sq = array_sum(array_map(fn($x) => $x * $x, $data1));
        $sum2Sq = array_sum(array_map(fn($x) => $x * $x, $data2));
        
        $pSum = array_sum(array_map(fn($x, $y) => $x * $y, $data1, $data2));
        
        $numerator = $pSum - ($sum1 * $sum2 / $n);
        $denominator = sqrt(($sum1Sq - ($sum1 * $sum1 / $n)) * ($sum2Sq - ($sum2 * $sum2 / $n)));
        
        if ($denominator == 0) {
            return 0.0;
        }
        
        return round($numerator / $denominator, 4);
    }
}
