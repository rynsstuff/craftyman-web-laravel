@extends('master')
@section('title', 'Vendor Details')
@section('content')
<div class="mx-auto max-w-7xl px-6 py-12">
        {{-- Header --}}
        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark">
            Step 5 of 5 <span class="mx-1 text-gray-400">•</span>
            <span class="font-medium normal-case text-gray-500">Production Handoff</span>
        </p>
        <h1 class="mt-4 text-3xl font-extrabold text-navy md:text-4xl">Vendor Profile &amp; Direct Order Handoff</h1>

        <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_21rem]">
            {{-- ===== KIRI ===== --}}
            <div class="space-y-8">

                {{-- Kartu profil --}}
                <section class="rounded-3xl bg-surface-alt p-6 shadow-md">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="grid size-16 shrink-0 place-items-center rounded-2xl bg-icon-tile text-navy">
                                <svg class="size-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-navy">{{ $vendor['name'] }}</h2>
                                <p class="mt-1 max-w-sm text-sm text-gray-600">{{ $vendor['tagline'] }}</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-icon-tile px-4 py-3 text-sm">
                            <p class="flex items-center gap-2">
                                <span class="grid size-6 place-items-center rounded-full bg-orange-500 text-xs text-white">★</span>
                                <strong class="text-lg text-navy">{{ number_format($vendor['rating'], 1) }}</strong>
                                <span class="text-gray-500">({{ $vendor['reviews'] }} reviews)</span>
                            </p>
                            <p class="mt-1 flex items-center gap-2 text-gray-600">
                                <span class="size-2 rounded-full bg-navy"></span>{{ $vendor['on_time'] }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-6 rounded-2xl bg-icon-tile p-4 text-sm leading-7 text-navy">
                        {{ $vendor['description'] }}
                    </p>
                </section>
                                {{-- Facilities --}}
                @php
                    $stats = [
                        ['label' => 'Daily Throughput',    'value' => $vendor['throughput'], 'note' => null,
                         'icon' => 'M20 7H4a1 1 0 00-1 1v3h18V8a1 1 0 00-1-1zM5 11v8a1 1 0 001 1h12a1 1 0 001-1v-8M10 15h4'],
                        ['label' => 'Standard Lead Time',  'value' => $vendor['lead_time'],  'note' => $vendor['rush_note'],
                         'icon' => 'M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
                    ];
                @endphp
                <section class="rounded-3xl bg-surface-alt p-6 shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Production Specs</p>
                    <h2 class="mt-1 text-xl font-bold text-navy">Facilities &amp; Manufacturing Capabilities</h2>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        {{-- Dua kartu daftar --}}
                        <div class="rounded-2xl bg-icon-tile p-5">
                            <h3 class="font-bold text-navy">Printing Methods Offered</h3>
                            <ul class="mt-4 space-y-2 text-sm text-gray-600">
                                @foreach ($vendor['methods'] as $method)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1.5 size-2 shrink-0 rounded-full bg-navy"></span>{{ $method }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="rounded-2xl bg-icon-tile p-5">
                            <h3 class="font-bold text-navy">Fabric Compatibilities</h3>
                            <ul class="mt-4 space-y-2 text-sm font-semibold text-navy">
                                @foreach ($vendor['fabrics'] as $fabric)
                                    <li>{{ $fabric }}</li>
                                @endforeach
                            </ul>
                            <p class="mt-4 text-xs text-gray-500">{{ $vendor['fabric_note'] }}</p>
                        </div>

                        {{-- Dua kartu statistik --}}
                        @foreach ($stats as $stat)
                            <div class="flex items-center justify-between gap-4 rounded-2xl bg-icon-tile p-5">
                                <div>
                                    <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                                    <p class="mt-1 text-xl font-extrabold text-navy">{{ $stat['value'] }}</p>
                                    @if ($stat['note'])
                                        <p class="mt-1 text-sm text-gray-500">{{ $stat['note'] }}</p>
                                    @endif
                                </div>
                                <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-surface-alt text-navy">
                                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="{{ $stat['icon'] }}"/>
                                    </svg>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
                                {{-- Gallery --}}
                <section class="rounded-3xl bg-surface-alt p-6 shadow-md">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Real Batch Outputs</p>
                            <h2 class="mt-1 text-xl font-bold text-navy">Completed Garment Runs &amp; Reviews</h2>
                        </div>
                        <a href="#" class="text-sm font-medium text-navy hover:text-brand-dark">
                            View all {{ $vendor['gallery_count'] }} gallery runs &rarr;
                        </a>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        @foreach ($vendor['gallery'] as $review)
                            <article class="rounded-2xl bg-icon-tile p-4">
                                {{-- Placeholder foto; ganti dengan <img> kalau aset sudah ada --}}
                                <div class="grid aspect-[4/3] place-items-center rounded-xl bg-surface text-gray-400">
                                    <svg class="size-10" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zM3 16l5-5 4 4 3-3 6 6"/>
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm tracking-widest text-orange-500" aria-label="{{ $review['stars'] }} stars">
                                    {{ str_repeat('★', $review['stars']) }}
                                </p>
                                <p class="mt-1 text-xs italic leading-5 text-navy">&ldquo;{{ $review['quote'] }}&rdquo;</p>
                                <p class="mt-2 text-xs text-gray-500">&mdash; {{ $review['author'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                {{-- Kontak --}}
                <section class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-surface-alt p-6 shadow-md">
                    <div class="min-w-0 space-y-3 text-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Direct Facility Inquiries</p>
                        <p class="flex items-center gap-2 font-medium text-navy">
                            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3zM3 7l9 7 9-7"/></svg>
                            <span class="truncate">{{ $vendor['email'] }}</span>
                        </p>
                        <p class="flex items-center gap-2 font-medium text-navy">
                            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>
                            {{ $vendor['phone'] }}
                        </p>
                        <p class="text-gray-600">{{ $vendor['address'] }}</p>
                    </div>

                    <a href="mailto:{{ $vendor['email'] }}"
                       class="rounded-lg bg-brand px-5 py-3 text-sm font-bold text-white shadow hover:bg-brand-dark">
                        Send Direct Message
                    </a>
                </section>
            </div>

            {{-- ===== KANAN ===== --}}
            <aside class="space-y-6">
                                <div class="rounded-3xl bg-surface-alt p-6 shadow-md">
                    <p class="text-sm text-gray-500">Production Package</p>
                    <h2 class="text-xl font-bold text-navy">Design Spec Handoff</h2>

                    {{-- Ringkasan desain --}}
                    <div class="mt-5 flex items-center gap-3 rounded-2xl bg-icon-tile p-3">
                        <div class="grid size-14 shrink-0 place-items-center rounded-lg bg-white text-navy">
                            <svg class="size-8" viewBox="0 0 100 100" aria-hidden="true">
                                <path d="M35 10 L10 25 L20 40 L30 35 L30 90 L70 90 L70 35 L80 40 L90 25 L65 10 Q50 22 35 10 Z" fill="#e5e7eb" stroke="#9ca3af"/>
                            </svg>
                        </div>
                        <div class="min-w-0 text-sm">
                            <p class="truncate font-semibold text-navy">{{ $spec['name'] }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $spec['color'] }} &bull; {{ $spec['fabric'] }}</p>
                            <p class="text-xs font-bold text-navy">SKU: {{ $spec['code'] }}</p>
                        </div>
                    </div>

                    {{-- Checklist --}}
                    <h3 class="mt-6 font-semibold text-navy">Validated Assets Checklist</h3>
                    <ul class="mt-3 space-y-3 text-sm text-gray-600">
                        @foreach ([
                            '300 DPI Vector PDF / SVG package ready',
                            'Front Chest Placement: 10.5″ × 8.2″',
                            'Color Separation: 2 Spot Colors',
                            'Target Batch Quantity: ' . $spec['quantity'] . ' pcs',
                        ] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 size-2 shrink-0 rounded-full bg-navy"></span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>

                    {{-- Harga --}}
                    <div class="mt-6 rounded-2xl bg-icon-tile p-4 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Unit Price</span>
                            <span class="font-bold text-navy">Rp {{ number_format($vendor['unit_price'], 0, ',', '.') }} / pc</span>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-gray-600">Screen &amp; Film Setup Fee</span>
                            <span class="font-bold text-navy">
                                @if (! is_numeric($vendor['setup']))
                                    {{ $vendor['setup'] }}
                                @elseif ($vendor['setup'] > 0)
                                    Rp {{ number_format($vendor['setup'], 0, ',', '.') }}
                                @else
                                    Rp 0 (Waived)
                                @endif
                            </span>
                        </div>
                        <div class="mt-3 flex items-end justify-between border-t border-gray-300 pt-3">
                            <span class="font-bold text-navy">Estimated Order Total</span>
                            <span class="text-right">
                                <span class="block text-xl font-extrabold text-navy">Rp {{ number_format($vendor['batch_total'], 0, ',', '.') }}</span>
                                <span class="block text-xs text-gray-500">Excl. local shipping + tax</span>
                            </span>
                        </div>
                    </div>

                    {{-- Aksi --}}
                    <a href="{{ $vendor['website'] }}" target="_blank" rel="noopener"
                       class="mt-6 block rounded-lg bg-brand-dark px-5 py-3 text-center text-sm font-bold text-white shadow hover:bg-brand">
                        Visit Vendor Website to Order &rarr;
                    </a>
                    <button type="button" id="copyLink"
                            class="mt-3 block w-full rounded-lg bg-white px-5 py-3 text-sm font-medium text-navy shadow hover:bg-surface">
                        Copy Design Spec &amp; Handoff Link
                    </button>
                </div>

                {{-- Zero commission --}}
                <div class="rounded-3xl bg-surface-alt p-6 shadow-md">
                    <h3 class="font-bold text-navy">Zero Commission Handoff</h3>
                    <p class="mt-2 text-xs leading-6 text-gray-600">
                        Independent Platform Notice: Craftyman connects creators directly with printers.
                        You will finalize specs and submit payment directly on {{ $vendor['name'] }}'s
                        secure portal. No commissions or middleman markups are added to your invoice.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@push('scripts')
    <script>
        document.getElementById('copyLink').addEventListener('click', async (e) => {
            const btn = e.currentTarget, label = btn.textContent;
            try {
                await navigator.clipboard.writeText(window.location.href);
                btn.textContent = 'Link copied!';
            } catch {
                btn.textContent = 'Copy failed';
            }
            setTimeout(() => btn.textContent = label, 1800);
        });
    </script>
@endpush
@endsection