<?php

namespace App\Services;

class PriceCalculator{
    public const BULK_THRESHOLD = 30;
    public const BULK_DISCOUNT = 0.14;

    public function batchTotal(int $unitPrice, int $quantity): int{
        return $unitPrice * $quantity;
    }

    public function bulkUnitPrice(int $unitPrice): int{
        return (int) round($unitPrice * (1 - self::BULK_DISCOUNT));
    }

    public function percentAboveLowest(int $price, int $lowest): int{
        return (int) round(($price - $lowest) / $lowest * 100);
    }

    public function withPrices(array $vendors, int $quantity): array{
        if ($vendors === []) return[];

        $lowest = min(array_column($vendors, 'unit_price'));

        return array_map(function(array $vendor) use ($quantity, $lowest){
            $vendor['batch_total'] = $this->batchTotal($vendor['unit_price'], $quantity);
            $vendor['percent_above_lowest'] = $this->percentAboveLowest($vendor['unit_price'], $lowest);
            $vendor['bulk_unit_price'] = $this->bulkUnitPrice($vendor['unit_price']);

            return $vendor;
        }, $vendors);
    } 
}