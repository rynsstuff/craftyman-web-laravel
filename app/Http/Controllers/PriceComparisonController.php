<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use Illuminate\View\View;

class PriceComparisonController extends Controller
{
    public function index(PriceCalculator $calculator, DesignDraft $draft): View
    {
        $spec = $draft->spec();

        $rows = Vendor::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Vendor $vendor) => $vendor->toCardArray())
            ->all();

        $vendors = $calculator->withPrices($rows, $spec['quantity']);

        return view('pages.price', [
            'spec' => $spec,
            'vendors' => $vendors,
            'cheapest' => collect($vendors)->sortBy('unit_price')->first(),
            'fastest' => collect($vendors)->sortBy('turnaround_days')->first(),
            'bulk' => [
                'threshold' => PriceCalculator::BULK_THRESHOLD,
                'percent' => (int) round(PriceCalculator::BULK_DISCOUNT * 100),
            ],
        ]);
    }
}