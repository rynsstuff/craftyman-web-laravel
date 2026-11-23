<?php

namespace App\Http\Controllers;

use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use App\Support\DummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorDetailController extends Controller
{
    public function show(int $id, PriceCalculator $calculator, DesignDraft $draft): View
    {
        $spec = $draft->spec();
        $vendors = $calculator->withPrices(DummyData::vendors(), $spec['quantity']);

        $vendor = collect($vendors)->firstWhere('id', $id);
        abort_if(! $vendor, 404);

        $vendor += DummyData::vendorProfile($id);

        return view('pages.vendordetails', compact('vendor', 'spec'));
    }
}
