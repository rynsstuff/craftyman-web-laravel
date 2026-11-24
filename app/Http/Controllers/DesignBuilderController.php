<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignBuilderController extends Controller
{
    public function index():View{
        return view('pages.designbuilder', DummyData::builder() + ['draft' => session('design_draft'),]);
    }

    public function saveDraft(Request $request): JsonResponse{
        $draft = $request->validate([
            'text'   => ['nullable', 'string', 'max:40'],
            'font'   => ['required', 'string', 'max:50'],
            'fill'   => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'size'   => ['required', 'integer', 'between:16,72'],
            'arch'   => ['required', 'integer', 'between:-40,40'],
            'style'  => ['required', 'string', 'max:30'],
            'color'  => ['required', 'string', 'max:50'],
            'method' => ['required', 'string', 'max:20'],
            'artX'     => ['nullable', 'integer', 'between:-60,60'],
            'artY'     => ['nullable', 'integer', 'between:-60,60'],
            'artScale' => ['nullable', 'integer', 'between:25,400'],
            'name' => ['nullable', 'string', 'max:40'],
        ]);

        session(['design_draft' => $draft]);

        return response()->json(['saved_at' => now()->format('H:i:s')]);
    }
}
