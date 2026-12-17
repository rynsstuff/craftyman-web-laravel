<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use Illuminate\View\View;

class VendorController extends Controller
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

        return view('pages.vendors', [
            'spec' => $spec,
            'vendors' => $calculator->withPrices($rows, $spec['quantity']),
        ]);
    }
}