@extends('master')
@section('title', 'Vendor Recommendations')
@section('content')
    <div class="mx-auto max-w-6xl px-6 py-12">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
            <span class="text-brand-dark">Step 3 of 5</span>
            <span class="mx-2">•</span>
            Vendor Recommendations
        </p>
        <div class="mt-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h1 class="text-4xl font-extrabold text-navy">Recommended Printing Vendors</h1>
            <span class="w-fit rounded-full bg-icon-tile px-4 py-1 text-sm font-semibold text-navy">
                {{ count($vendors) }} vendors matched to your spec
            </span>
        </div>
        <section class="mt-8 flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-bold text-navy">{{$spec['name']}}</h2>
                    <span class="rounded bg-surface px-2 py-0.5 text-xs text-gray-500">{{$spec['code']}}</span>
                    <span class="rounded bg-icon-tile px-2 py-0.5 text-xs font-semibold text-navy">{{$spec['color']}}</span>
                </div>
                <p class="mt-2 text-sm text-gray-600">
                    Target Batch: {{ $spec['quantity'] }} pcs
                    • Fabric: {{ $spec['fabric'] }}
                    • Print: {{ $spec['print'] }}
                </p>
            </div>
            <a href="{{ route('design-studio') }}" class="w-fit rounded-lg bg-icon-tile px-5 py-2 font-semibold text-navy hover:bg-surface-alt">Edit Spec</a>
        </section>
        <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex flex-wrap gap-3">
                <select class="rounded-lg bg-surface px-4 py-2 text-sm text-navy">
                    <option>Method: Silk Screen / DTF</option>
                    <option>Method: Embroidery</option>
                </select>
                <select class="rounded-lg bg-surface px-4 py-2 text-sm text-navy">
                    <option>Fabric: Heavyweight Cotton (200+ GSM)</option>
                    <option>Fabric: Blends</option>
                </select>
                <select class="rounded-lg bg-surface px-4 py-2 text-sm text-navy">
                    <option>Speed: Standard (3-7 Days)</option>
                    <option>Speed: Rush</option>
                </select>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3 text-sm">
                <span class="text-gray-500">Sort by:</span>
                <span class="rounded-lg bg-brand/15 px-3 py-1 font-semibold text-brand-dark">Best Match</span>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-gray-500">Active match parameters:</span>
                <span class="rounded-full bg-surface px-3 py-1 font-semibold text-navy">{{ $spec['quantity'] }} units</span>
                <span class="rounded-full bg-surface px-3 py-1 font-semibold text-navy">Pantone Coated</span>
                <a href="{{ route('vendors') }}" class="font-semibold text-brand-dark hover:underline">Reset Filters</a>
            </div>
        </section>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($vendors as $vendor)
                <article class="rounded-2xl bg-white p-6 shadow-sm">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-xl font-bold text-navy">{{ $vendor['name'] }}</h3>
                            @isset($vendor['badge'])
                                <span class="rounded-full bg-brand/15 px-2 py-0.5 text-xs font-semibold text-brand-dark">
                                    {{ $vendor['badge'] }}
                                </span>
                            @endisset
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $vendor['city'] }} • ★ {{ $vendor['rating'] }} ({{ $vendor['reviews'] }} reviews)
                        </p>
                    </div>
                    <dl class="mt-5 grid grid-cols-2 gap-4 rounded-xl bg-surface p-4 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase text-gray-500">Core Tech</dt>
                            <dd class="mt-1 text-navy">{{ $vendor['core_tech'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase text-gray-500">Garment Stocks</dt>
                            <dd class="mt-1 text-navy">{{ $vendor['stocks'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase text-gray-500">Order Min.</dt>
                            <dd class="mt-1 text-navy">{{ $vendor['min_order'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase text-gray-500">Turnaround</dt>
                            <dd class="mt-1 text-navy">{{ $vendor['turnaround'] }}</dd>
                        </div>
                    </dl>
                    <p class="mt-4 rounded-xl bg-brand/10 p-4 text-sm text-navy">
                        <span class="font-bold">Why Recommended:</span> {{ $vendor['reason'] }}
                    </p>
                    <div class="mt-5 flex items-end justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Estimated Unit Price</p>
                            <p class="text-3xl font-extrabold text-navy">
                                Rp {{ number_format($vendor['batch_total'], 0, ',', '.') }}
                                <span class="text-sm font-normal text-gray-500">/ unit</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Estimated Batch Total</p>
                            <p class="text-2xl font-extrabold text-brand-dark">
                                Rp {{ number_format($vendor['unit_price'] * $spec['quantity'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <button type="button" class="rounded-lg bg-icon-tile px-4 py-3 text-sm font-semibold text-navy hover:bg-surface-alt">
                            Quick Quote Sheet
                        </button>
                        <a href="{{ route('vendor-details') }}"
                           class="rounded-lg bg-navy px-4 py-3 text-center text-sm font-semibold text-white hover:opacity-90">
                            View Vendor Details &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
        <section class="mt-6 flex flex-col gap-4 rounded-2xl border border-brand/40 bg-brand/10 p-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-navy">Bulk Discount Threshold Detected</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Increasing your order from {{ $spec['quantity'] }} to 30 units unlocks a lower wholesale rate across the matched vendors.
                </p>
            </div>
            <button type="button" class="w-fit rounded-lg bg-white px-5 py-2 text-sm font-semibold text-navy shadow-sm hover:bg-surface">
                Adjust Quantity to 30 pcs
            </button>
        </section>
    </div>
@endsection