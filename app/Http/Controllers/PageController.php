<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View{
        $featuredProducts = [
            [
                'name' => 'Acid Wash Crew',
                'tag' => 'Vintage Tee',
                'price' => '179200',
                'shirt_color' => '#1f1f1f',
                'bg_color' => '#cfd3d8',
                'featured' => false
            ],
            [
                'name' => 'Heavyweight 280GSM',
                'tag' => 'Oversized Fit',
                'price' => '153400',
                'shirt_color' => '#f1ebdc',
                'bg_color' => '#d9d4c6',
                'featured' => true
            ],
            [
                'name' => 'Essential Blend',
                'tag' => 'Embroidered',
                'price' => '204800',
                'shirt_color' => '#6f8f78',
                'bg_color' => '#d3dad3',
                'featured' => false
            ],
        ];

        return view('pages.home', compact('featuredProducts'));
    }
}
