@extends('master')
@section('title', 'Price Comparison')
@section('content')
    <div class="mx-auto max-w-6xl px-6 py-12">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
            <span class="text-brand-dark">Step 4 of 5</span>
            <span class="mx-2">•</span>
            Price Comparison

        </p>
        <div class="mt-4 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <h1 class="text-4xl font-extrabold text-navy">Price Comparison</h1>
                <p class="mt-2 text-gray-500">
                    Side-by-side cost breakdown for {{ $spec['quantity'] }} pcs • {{ $spec['name'] }}
                </p>
            </div>
            <div class="flex gap-3">
                <button type="button" class="rounded-lg bg-icon-tile px-5 py-2 text-sm font-semibold text-navy hover:bg-surface-alt">Export PDF</button>
                <button type="button" class="rounded-lg bg-icon-tile px-5 py-2 text-sm font-semibold text-navy hover:bg-surface-alt">Share Quote</button>
            </div>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Lowest Unit Price</p>
                <p class="mt-2 text-3xl font-extrabold text-brand-dark">Rp {{ number_format($cheapest['unit_price'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $cheapest['name'] }}</p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Lowest Batch Total</p>
                <p class="mt-2 text-3xl font-extrabold text-navy">Rp {{ number_format($cheapest['batch_total'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $spec['quantity'] }} pcs • {{ $cheapest['name'] }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fastest Turnaround</p>
                <p class="mt-2 text-3xl font-extrabold text-navy">{{ $fastest['turnaround'] }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $fastest['name'] }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Potential Savings</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-700">{{ $bulk['percent'] }}%</p>
                <p class="mt-1 text-sm text-gray-500">Order {{ $bulk['threshold'] }} pcs to unlock Tier-2</p>
            </div>
        </div>
        @php
            $col = fn ($vendor) => $vendor['id'] === $cheapest['id'] ? 'bg-brand/10' : '';
        @endphp

        <section class="mt-8 overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-surface-alt">
                            <th class="px-5 py-5 font-semibold text-gray-500">Specification</th>
                            @foreach ($vendors as $vendor)
                                <th class="px-5 py-5 align-top {{ $col($vendor) }}">
                                    <p class="font-bold text-navy">{{ $vendor['name'] }}</p>
                                    <p class="text-xs font-normal text-gray-500">{{ $vendor['city'] }}</p>
                                    @isset($vendor['badge'])
                                        <span class="mt-1 inline-block rounded-full bg-brand/15 px-2 py-0.5 text-xs font-semibold text-brand-dark">
                                            {{ $vendor['badge'] }}
                                        </span>
                                    @endisset
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Unit Price</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-lg font-bold text-navy {{ $col($vendor) }}">
                                    Rp {{ number_format($vendor['unit_price'], 0, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Batch Total ({{ $spec['quantity'] }} pcs)</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 font-bold text-navy {{ $col($vendor) }}">
                                    Rp {{ number_format($vendor['batch_total'], 0, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Price vs. Lowest</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 font-semibold {{ $col($vendor) }}">
                                    @if ($vendor['percent_above_lowest'] === 0)
                                        <span class="text-brand-dark">Lowest</span>
                                    @else
                                        <span class="text-amber-700">+{{ $vendor['percent_above_lowest'] }}%</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Setup &amp; Film Prep</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">{{ $vendor['setup'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Shipping</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">{{ $vendor['shipping'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Price at {{ $bulk['threshold'] }} pcs (Tier-2)</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">
                                    Rp {{ number_format($vendor['bulk_unit_price'], 0, ',', '.') }} / unit
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Turnaround</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">{{ $vendor['turnaround'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Order Minimum</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">{{ $vendor['min_order'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Core Tech</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">{{ $vendor['core_tech'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="px-5 py-4 font-semibold text-gray-500">Rating</th>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-4 text-navy {{ $col($vendor) }}">★ {{ $vendor['rating'] }} ({{ $vendor['reviews'] }})</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-5"></td>
                            @foreach ($vendors as $vendor)
                                <td class="px-5 py-5 {{ $col($vendor) }}">
                                    @if ($vendor['id'] === $cheapest['id'])
                                    <a href="{{ route('vendor-details', $vendor['id']) }}">
                                        <button type="button" class="w-full rounded-lg bg-brand px-4 py-3 font-semibold text-white hover:bg-brand-dark">
                                            Select Vendor
                                        </button>
                                    </a>
                                    @else
                                        <a href="{{ route('vendor-details', $vendor['id']) }}"
                                           class="block rounded-lg bg-icon-tile px-4 py-3 text-center font-semibold text-navy hover:bg-surface-alt">
                                            View Details
                                        </a>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        @php
            $maxPrice = max(array_column($vendors, 'unit_price'));
        @endphp
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="text-xl font-bold text-navy">Unit Price per Vendor</h2>
                <p class="mt-1 text-sm text-gray-500">Estimated price per garment at {{ $spec['quantity'] }} pcs</p>

                <div class="mt-6 space-y-5">
                    @foreach ($vendors as $vendor)
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-navy">{{ $vendor['name'] }}</span>
                                <span class="font-bold {{ $vendor['id'] === $cheapest['id'] ? 'text-brand-dark' : 'text-navy' }}">
                                    Rp {{ number_format($vendor['unit_price'], 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="mt-1 h-6 overflow-hidden rounded-full bg-surface">
                                <div class="h-full rounded-full {{ $vendor['id'] === $cheapest['id'] ? 'bg-brand' : 'bg-slate-300' }}"
                                     style="width: {{ round($vendor['unit_price'] / $maxPrice * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="rounded-2xl border border-brand/40 bg-brand/10 p-6">
                <span class="rounded-full bg-brand px-2 py-0.5 text-xs font-semibold uppercase text-white">Bulk Discount</span>
                <h2 class="mt-3 text-xl font-bold text-navy">Save {{ $bulk['percent'] }}% with {{ $bulk['threshold'] }} pcs</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Moving from {{ $spec['quantity'] }} to {{ $bulk['threshold'] }} units unlocks the Tier-2 rate at all matched vendors.
                </p>
                <ul class="mt-4 space-y-2">
                    @foreach ($vendors as $vendor)
                        <li class="flex items-center justify-between rounded-lg bg-white px-4 py-2 text-sm">
                            <span class="text-navy">{{ Str::before($vendor['name'], ' ') }}</span>
                            <span class="font-semibold text-brand-dark">
                                {{ number_format($vendor['unit_price'], 0, ',', '.') }}
                                &rarr;
                                {{ number_format($vendor['bulk_unit_price'], 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
                <button type="button" class="mt-4 w-full rounded-lg bg-navy px-4 py-3 text-sm font-semibold text-white hover:opacity-90">
                    Adjust Quantity to {{ $bulk['threshold'] }} pcs
                </button>
            </section>
        </div>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('vendors') }}"
                class="rounded-lg bg-icon-tile px-5 py-3 text-center text-sm font-semibold text-navy hover:bg-surface-alt">
                &larr; Back to Vendors
            </a>
            <button type="button" class="rounded-lg bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-brand-dark">
                Proceed with {{ $cheapest['name'] }} &rarr;
            </button>
        </div>
    </div>
@endsection