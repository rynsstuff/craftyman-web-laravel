@extends('master')
@section('title', 'Design Preview')
@section('content')
    @php
        $fs = $design['size'] * 0.4;
        $y1 = 168;
        $y2 = $y1 + $fs * 1.25;
        $bend = -$design['arch'] * 1.4;
        $words = preg_split('/\s+/', trim($design['text']), -1, PREG_SPLIT_NO_EMPTY);
        $line1 = $words[0] ?? '';
        $line2 = implode(' ', array_slice($words, 1));
        $textStyle = "font-family: '{$design['font']}', sans-serif; fill: {$design['fill']}; font-size: {$fs}px";
    @endphp

    <div class="mx-auto max-w-6xl px-6 py-12">
        <div class="flex flex-wrap items-center gap-4">
            <span class="rounded-full bg-brand-dark px-6 py-3 text-sm font-bold uppercase text-white">Step 2 of 5</span>
            <h1 class="text-xl font-bold text-navy">Design Preview &amp; Specification Review</h1>
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <section class="self-start rounded-3xl bg-surface-alt p-6 shadow-md">
                <div class="relative rounded-2xl bg-white/70 p-6">
                    <div class="absolute right-4 top-4 flex gap-2">
                        <button type="button" aria-label="Zoom" class="grid size-9 place-items-center rounded-lg bg-surface-alt text-navy">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" aria-label="Fullscreen" class="grid size-9 place-items-center rounded-lg bg-surface-alt text-navy">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/></svg>
                        </button>
                    </div>
                    <svg viewBox="0 0 400 400" class="mx-auto w-full max-w-md" role="img" aria-label="T-shirt preview">
                        <defs>
                            <filter id="drop" x="-20%" y="-20%" width="140%" height="150%">
                                <feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#6c7aa6" flood-opacity=".28"/>
                            </filter>
                            <path id="arc1" d="M120 {{ $y1 }} Q200 {{ $y1 + $bend }} 280 {{ $y1 }}" fill="none"/>
                            <path id="arc2" d="M120 {{ $y2 }} Q200 {{ $y2 + $bend }} 280 {{ $y2 }}" fill="none"/>
                        </defs>
                        <path class="stroke-slate-300" style="fill: {{ $design['color']['hex'] }}" filter="url(#drop)"
                              d="M150 28 Q200 62 250 28 L332 62 L372 150 L316 172 L306 150 L306 372 L94 372 L94 150 L84 172 L28 150 L68 62 Z"/>
                        <path class="fill-slate-200" d="M150 28 Q200 66 250 28 Q200 12 150 28Z"/>
                        <path id="emblem" d="M168 130 q8 -9 16 0 t16 0 t16 0 t16 0" fill="none" stroke="#5aa58f" stroke-width="3.2" stroke-linecap="round"/>
<image
    id="artImage"
    class="hidden"
    x="140"
    y="110"
    width="120"
    height="42"
    preserveAspectRatio="xMidYMid meet"
    transform="translate({{ $design['artX'] }} {{ $design['artY'] }}) translate(200 131) scale({{ $design['artScale'] / 100 }}) translate(-200 -131)"
/>
                        <text class="font-bold" text-anchor="middle" style="{{ $textStyle }}"><textPath href="#arc1" startOffset="50%">{{ $line1 }}</textPath></text>
                        <text class="font-bold" text-anchor="middle" style="{{ $textStyle }}"><textPath href="#arc2" startOffset="50%">{{ $line2 }}</textPath></text>
                        <text x="200" y="226" text-anchor="middle" class="fill-slate-500 text-[10px] tracking-[0.3em]">EST. 1994</text>
                    </svg>
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <span class="rounded-lg bg-brand px-5 py-2 text-sm font-semibold text-white">Front View</span>
                    <button type="button" disabled title="Coming soon"
                            class="rounded-lg bg-brand/20 px-5 py-2 text-sm font-semibold text-brand-dark disabled:cursor-not-allowed disabled:opacity-50">Back View</button>
                    <a href="{{ route('design-studio') }}"
                       class="ml-auto rounded-lg border border-brand px-5 py-2 text-sm font-semibold text-brand-dark hover:bg-brand/10">Edit Placement Color</a>
                </div>
            </section>
            <div class="space-y-6">
                @php
                    $rows = [
                        'Base Garment'     => $design['style']['name'],
                        'Color Profile'    => $design['color']['name'],
                        'Fabric Weight'    => $spec['fabric'],
                        'Print Placement'  => 'Front Center Chest',
                        'Print Dimensions' => '10.5″ W × 8.2″ H',
                        'Est. Ink Passes'  => '2 Colors (' . $design['fill'] . ' & #5AA58F)',
                    ];
                    $techs = ['DTG' => 'DTG', 'Screen' => 'Screen Print (>20 pcs)', 'DTF' => 'DTF'];
                @endphp
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Garment Blueprint</p>
                    <h2 class="mt-1 text-4xl font-extrabold text-navy">Custom Production Specs</h2>
                </div>
                <dl class="grid grid-cols-[9rem_1fr] items-center gap-x-4 gap-y-4 rounded-3xl bg-surface-alt p-6 text-sm shadow-md">
                    @foreach ($rows as $label => $value)
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="font-medium text-navy">{{ $value }}</dd>
                    @endforeach
                    <dt class="text-gray-500">Compatible Tech</dt>
                    <dd class="flex flex-wrap gap-2">
                        @foreach ($techs as $id => $label)
                            <span class="rounded-md px-3 py-1 text-xs font-semibold {{ $design['method'] === $id ? 'bg-brand-dark text-white' : 'bg-icon-tile text-navy' }}">
                                {{ $label }}
                            </span>
                        @endforeach
                    </dd>
                    <dt class="text-gray-500">Target Order Run</dt>
                    <dd class="font-medium text-navy">{{ $spec['quantity'] }} pcs</dd>
                </dl>
                <div class="rounded-3xl bg-navy p-6 text-white shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand">Estimated Budget Guide</p>
                        <span class="rounded-md bg-white/10 px-3 py-1 text-xs font-semibold">{{ $spec['quantity'] }} QTY Bracket</span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold">
                        Rp {{ number_format($lowest['unit_price'], 0, ',', '.') }}
                        <span class="text-gray-400">-</span>
                        Rp {{ number_format($highest['unit_price'], 0, ',', '.') }}
                        <span class="text-base font-medium text-gray-300">/ Unit</span>
                    </p>
                    <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4 text-sm">
                        <span class="text-gray-300">Estimated Run Total</span>
                        <span class="font-bold">
                            Rp {{ number_format($lowest['batch_total'], 0, ',', '.') }}
                            - Rp {{ number_format($highest['batch_total'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('vendors') }}"
                       class="rounded-lg bg-brand px-6 py-3 font-bold text-white shadow hover:bg-brand-dark">
                        Find Matching Vendors &rarr;
                    </a>
                    <a href="{{ route('design-studio') }}"
                       class="rounded-lg bg-white px-6 py-3 font-bold text-navy shadow hover:bg-surface">
                        Edit in Builder
                    </a>
                    <button type="button" disabled title="Coming soon"
                            class="rounded-lg bg-icon-tile px-6 py-3 font-bold text-navy opacity-60">
                        Download Spec Sheet
                    </button>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-white p-3 text-sm shadow-sm">
                    <span class="font-semibold text-gray-500">Share Link</span>
                    <span class="min-w-0 flex-1 truncate text-navy">{{ url('/design-preview') }}</span>
                </div>
                <div class="rounded-xl border-l-4 border-brand bg-white p-4 text-sm text-gray-600 shadow-sm">
                    <strong class="text-navy">Notice:</strong>
                    Craftyman calculates estimated pricing from vendor formulas. You will confirm
                    verified quotes directly on each vendor's own site.
                </div>
            </div>
        </div>
    </div>
@push('scripts')
    <script>
        (() => {
            let art = null;
            try { art = JSON.parse(localStorage.getItem('craftyman_artwork')); } catch {}
            if (!art || !art.dataUrl) return;

            const img = document.getElementById('artImage');
            img.setAttribute('href', art.dataUrl);
            img.classList.remove('hidden');
            document.getElementById('emblem').classList.add('hidden');
        })();
    </script>
@endpush
@endsection
