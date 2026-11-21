@extends('master')
@section('title', 'Design Preview')
@section('content')
  <?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DesignStudioController extends Controller
{
    public function index()
    {
        return view('design-studio', [
            'project' => ['name' => 'Coastal Run Club 1994', 'version' => 'v1.4'],
            'styles' => [
                ['id' => 'classic', 'name' => 'Classic Heavyweight', 'price' => 6.40, 'model' => 'Heavyweight Crew'],
                ['id' => 'vintage', 'name' => 'Vintage Washed',      'price' => 8.10, 'model' => 'Washed Crew'],
                ['id' => 'tri',     'name' => 'Tri-Blend Athletic',  'price' => 7.25, 'model' => 'Athletic Crew'],
                ['id' => 'organic', 'name' => 'Organic Cotton Raw',  'price' => 9.50, 'model' => 'Organic Crew'],
            ],
            'colors' => [
                ['name' => 'Optic White', 'hex' => '#ffffff'],
                ['name' => 'Midnight',    'hex' => '#1b2540'],
                ['name' => 'Fog',         'hex' => '#c8d0dc'],
                ['name' => 'Forest',      'hex' => '#3f4d3a'],
                ['name' => 'Seafoam',     'hex' => '#5aa58f'],
                ['name' => 'Sand',        'hex' => '#e3a35a'],
            ],
            'methods' => [
                ['id' => 'DTG',    'adder' => 5.60, 'note' => 'DTG print • full color'],
                ['id' => 'Screen', 'adder' => 5.05, 'note' => 'Screen print • 2 spot colors'],
                ['id' => 'DTF',    'adder' => 5.90, 'note' => 'DTF transfer • full color'],
            ],
            'fills' => ['#0F1B33', '#5aa58f', '#ffffff', '#c0453a'],
            'fonts' => ['Syne', 'Inter', 'Playfair Display', 'Space Grotesk'],
            'quantity' => 25,
        ]);
    }

    public function saveDraft(Request $request): JsonResponse
    {
        $data = $request->validate([
            'text'   => 'required|string|max:60',
            'font'   => 'required|string|max:40',
            'fill'   => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'size'   => 'required|integer|min:12|max:72',
            'arch'   => 'required|integer|min:-40|max:40',
            'style'  => 'required|string',
            'color'  => 'required|string',
            'method' => 'required|string',
        ]);

        // Ganti dengan model/database sesuai kebutuhan (mis. Design::updateOrCreate(...))
        session(['design_draft' => $data + ['saved_at' => now()->toIso8601String()]]);

        return response()->json(['ok' => true, 'saved_at' => now()->format('H:i:s')]);
    }
}
@endsection
