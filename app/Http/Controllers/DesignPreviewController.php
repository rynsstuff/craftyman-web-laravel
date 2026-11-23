<?php

namespace App\Http\Controllers;

use App\Services\DesignDraft;
use App\Services\PriceCalculator;
use App\Support\DummyData;
use Illuminate\Http\Request;

class DesignPreviewController extends Controller
{
    public function index(DesignDraft $draft, PriceCalculator $calculator){
        $spec = DummyData::spec();
        $vendors = $calculator->withPrices(DummyData::vendors(), $spec['quantity']);

        return view('pages.designpreview', [
            'design'  => $draft->current(),
            'spec'    => $spec,
            'lowest'  => collect($vendors)->sortBy('unit_price')->first(),
            'highest' => collect($vendors)->sortByDesc('unit_price')->first(),
        ]);
    }
}
