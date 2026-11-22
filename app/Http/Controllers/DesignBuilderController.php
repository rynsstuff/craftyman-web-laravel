<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesignBuilderController extends Controller
{
    private const QUANTITY = 25;

    /** Katalog tunggal: dipakai untuk view, validasi, dan hitung harga. */
    private function catalog(): array
    {
        return [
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
        ];
    }

    /** GET /design-builder — halaman builder. */
    public function index(): View
    {
        return view('design-studio', $this->catalog() + [
            'project'  => ['name' => 'Coastal Run Club 1994', 'version' => 'v1.4'],
            'quantity' => self::QUANTITY,
        ]);
    }

    /** POST /design-builder/quote — harga per pcs dihitung di server. */
    public function quote(Request $request): JsonResponse
    {
        $c = $this->catalog();

        $data = $request->validate([
            'style'  => ['required', Rule::in(array_column($c['styles'], 'id'))],
            'method' => ['required', Rule::in(array_column($c['methods'], 'id'))],
            'qty'    => 'sometimes|integer|min:1|max:10000',
        ]);

        $style  = collect($c['styles'])->firstWhere('id', $data['style']);
        $method = collect($c['methods'])->firstWhere('id', $data['method']);
        $qty    = $data['qty'] ?? self::QUANTITY;

        $unit = round($style['price'] + $method['adder'], 2);

        return response()->json([
            'unit_price' => $unit,
            'quantity'   => $qty,
            'total'      => round($unit * $qty, 2),
            'currency'   => 'USD',
        ]);
    }

    /** POST /design-builder/artwork — unggah SVG/PNG. */
    public function uploadArtwork(Request $request): JsonResponse
    {
        $request->validate([
            'artwork' => ['required', 'file', 'mimes:svg,png', 'max:10240'], // 10 MB
        ]);

        $file = $request->file('artwork');
        $path = $file->store('artwork', 'public'); // jalankan: php artisan storage:link

        return response()->json([
            'ok'   => true,
            'name' => $file->getClientOriginalName(),
            'url'  => asset('storage/' . $path),
            'dpi_ready' => true, // ganti dengan pengecekan DPI sungguhan bila perlu
        ], 201);
    }

    /** POST /design-builder/draft — simpan draft desain. */
    public function saveDraft(Request $request): JsonResponse
    {
        $c = $this->catalog();

        $data = $request->validate([
            'text'   => 'required|string|max:60',
            'font'   => ['required', Rule::in($c['fonts'])],
            'fill'   => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'size'   => 'required|integer|min:12|max:72',
            'arch'   => 'required|integer|min:-40|max:40',
            'style'  => ['required', Rule::in(array_column($c['styles'], 'id'))],
            'color'  => ['required', Rule::in(array_column($c['colors'], 'name'))],
            'method' => ['required', Rule::in(array_column($c['methods'], 'id'))],
        ]);

        // Sementara disimpan di session. Ganti dengan database, misalnya:
        // $request->user()->designs()->updateOrCreate(['slug' => 'coastal-run-club-1994'], $data);
        session(['design_draft' => $data + ['saved_at' => now()->toIso8601String()]]);

        return response()->json(['ok' => true, 'saved_at' => now()->format('H:i:s')]);
    }
}

use Illuminate\Http\Request;

class DesignBuilderController extends Controller
{
    //
}
