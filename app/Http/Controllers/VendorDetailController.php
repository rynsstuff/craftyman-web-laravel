<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use Illuminate\View\View;

class VendorDetailController extends Controller
{
    public function show(int $id, PriceCalculator $calculator, DesignDraft $draft): View
    {
        $spec = $draft->spec();

        $models = Vendor::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $model = $models->firstWhere('id', $id);
        abort_if(! $model, 404);

        $model->load('reviews');

        $rows = $models->map(fn (Vendor $vendor) => $vendor->toCardArray())->all();
        $vendors = $calculator->withPrices($rows, $spec['quantity']);

        $vendor = collect($vendors)->firstWhere('id', $id);
        $vendor += $model->toProfileArray();

        return view('pages.vendordetails', compact('vendor', 'spec'));
    }
}