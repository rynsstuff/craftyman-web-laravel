<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignBuilderController extends Controller
{
    public function index():View{
        return view('pages.designbuilder', DummyData::builder());
    }
}
