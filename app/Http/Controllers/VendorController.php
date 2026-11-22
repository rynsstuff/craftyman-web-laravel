<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): View{
        return view('pages.vendors', [
            'spec' => DummyData::spec(),
            'vendors' => DummyData::vendors(),
        ]);
    }
    


}
