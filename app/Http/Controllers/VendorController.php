<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use App\Services\PriceCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(PriceCalculator $calculator): View{
        $spec = DummyData::spec();

        return view('pages.vendors', [
            'spec' => $spec,
            'vendors' => $calculator->withPrices(DummyData::vendors(), $spec['quantity']),
        ]);
    }
}
