<?php

namespace App\Http\Controllers;

use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use App\Support\DummyData;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PriceComparisonController extends Controller
{
    public function index(PriceCalculator $calculator, DesignDraft $draft): View{
        $spec = $draft->spec();
        $vendors = $calculator->withPrices(DummyData::vendors(), $spec['quantity']);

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