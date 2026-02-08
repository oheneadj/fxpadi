<?php

namespace App\Helpers;

class PriceFormatter
{
    /**
     * Format a price with special handling for very small decimals.
     * For prices like 0.0000000000454, it will display as 0.0₁₀454
     * where the subscript number indicates the count of leading zeros after the decimal.
     *
     * @param float|null $price
     * @param int $maxDecimals
     * @return string
     */
    public static function format(?float $price, int $maxDecimals = 8): string
    {
        if ($price === null) {
            return '-';
        }

        // For normal prices (>= 0.01), use standard formatting
        if ($price >= 0.01) {
            return '$' . number_format($price, 2);
        }

        // For prices between 0.0001 and 0.01
        if ($price >= 0.0001) {
            return '$' . number_format($price, 6);
        }

        // For very small prices, count leading zeros
        if ($price > 0) {
            $priceStr = sprintf('%.20f', $price);
            $parts = explode('.', $priceStr);
            $decimals = $parts[1] ?? '';
            
            // Count leading zeros
            $leadingZeros = 0;
            for ($i = 0; $i < strlen($decimals); $i++) {
                if ($decimals[$i] === '0') {
                    $leadingZeros++;
                } else {
                    break;
                }
            }

            // Get the significant digits (up to 4)
            $significantPart = substr($decimals, $leadingZeros, 4);
            
            // Format with subscript notation
            $subscriptNumbers = ['₀', '₁', '₂', '₃', '₄', '₅', '₆', '₇', '₈', '₉'];
            $subscript = '';
            foreach (str_split((string)$leadingZeros) as $digit) {
                $subscript .= $subscriptNumbers[(int)$digit];
            }

            return '$0.0' . $subscript . $significantPart;
        }

        return '$0.00';
    }

    /**
     * Format price as raw number without currency symbol.
     */
    public static function formatRaw(?float $price, int $decimals = 8): string
    {
        if ($price === null) {
            return '-';
        }

        if ($price >= 0.01) {
            return number_format($price, 2);
        }

        if ($price >= 0.0001) {
            return number_format($price, 6);
        }

        return number_format($price, $decimals);
    }
}
