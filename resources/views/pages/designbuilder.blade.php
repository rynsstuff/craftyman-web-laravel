@extends('master')
@section('title', 'Design Builder')
@section('content')
  

<div class="border-b border-surface-alt bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-brand-dark">Home</a>
            <span>/</span>
            <strong class="text-navy">{{ $project['name'] }}</strong>
            <span class="rounded-full bg-icon-tile px-2 py-0.5 text-xs font-semibold text-navy">
                Draft {{ $project['version'] }}
            </span>
        </div>
        <div class="flex items-center gap-3 text-sm">
            <span class="text-xs font-bold uppercase tracking-wide text-brand-dark">Step 1 of 5</span>
            <strong class="text-navy">Design Studio</strong>
            <div class="flex gap-1">
                <span class="block h-1.5 w-8 rounded-full bg-brand"></span>
                @for ($i = 0; $i < 4; $i++)
                    <span class="block h-1.5 w-5 rounded-full bg-surface-alt"></span>
                @endfor
            </div>
        </div>
        <div class="flex gap-2">
            <button id="undo" disabled
                    class="rounded-lg bg-icon-tile px-5 py-2 text-sm font-semibold text-navy hover:bg-surface-alt disabled:cursor-not-allowed disabled:opacity-40">
                Undo
            </button>
            <button id="redo" disabled
                    class="rounded-lg bg-icon-tile px-5 py-2 text-sm font-semibold text-navy hover:bg-surface-alt disabled:cursor-not-allowed disabled:opacity-40">
                Redo
            </button>
            <button data-save
                    class="rounded-lg bg-icon-tile px-5 py-2 text-sm font-semibold text-navy hover:bg-surface-alt">
                Save Draft
            </button>
        </div>
    </div>
</div>

<main class="studio">
    {{-- ============ LEFT: GARMENT ============ --}}
    <aside class="card panel">
        <div class="card-head"><h2>Garment</h2><span class="tag">215 GSM</span></div>

        <div class="label-row"><span class="label">1. STYLE</span><span class="accent small">{{ count($styles) }} options</span></div>
        <div class="options" id="styleList">
            @foreach ($styles as $i => $s)
                <button class="option {{ $i === 0 ? 'selected' : '' }}" data-style="{{ $s['id'] }}"
                        data-price="{{ $s['price'] }}" data-model="{{ $s['model'] }}">
                    <span class="radio"></span><span class="grow">{{ $s['name'] }}</span>
                    <span class="muted">${{ number_format($s['price'], 2) }}/pc</span>
                </button>
            @endforeach
        </div>

        <div class="label-row"><span class="label">2. BASE COLOR</span><span class="accent small" id="colorName">Optic White</span></div>
        <div class="swatches" id="baseColors">
            @foreach ($colors as $i => $c)
                <button class="swatch {{ $i === 0 ? 'selected' : '' }}" style="--c: {{ $c['hex'] }}"
                        data-hex="{{ $c['hex'] }}" data-name="{{ $c['name'] }}" aria-label="{{ $c['name'] }}"></button>
            @endforeach
        </div>

        <div class="label-row"><span class="label">3. PRODUCTION METHOD</span></div>
        <div class="segmented" id="methods">
            <span class="thumb"></span>
            @foreach ($methods as $m)
                <button class="{{ $m['id'] === 'Screen' ? 'active' : '' }}" data-method="{{ $m['id'] }}"
                        data-adder="{{ $m['adder'] }}" data-note="{{ $m['note'] }}">{{ $m['id'] }}</button>
            @endforeach
        </div>

        <div class="label-row"><span class="label">4. ARTWORK</span><span class="accent small">SVG / PNG</span></div>
        <label class="dropzone" id="dropzone">
            <input type="file" id="fileInput" accept=".svg,.png" hidden>
            <strong>Drop file or browse</strong>
            <small>Vector outline recommended • min 300 DPI</small>
        </label>
        <div class="file-chip" id="fileChip">
            <div><strong id="fileName">wave_emblem.svg</strong><small>300 DPI • Print Ready</small></div>
            <button id="fileRemove" aria-label="Remove file">&times;</button>
        </div>
    </aside>

    {{-- ============ CENTER: CANVAS ============ --}}
    <section class="center">
        <div class="card toolbar">
            <div class="tabs" id="viewTabs">
                <span class="thumb"></span>
                <button class="active" data-view="front">Front</button>
                <button data-view="back">Back</button>
                <button data-view="sleeve">Sleeve</button>
            </div>
            <div class="zoom">
                <button id="zoomOut" aria-label="Zoom out">&minus;</button>
                <span id="zoomVal">100%</span>
                <button id="zoomIn" aria-label="Zoom in">+</button>
                <button class="grid-btn" id="gridBtn">Grid</button>
            </div>
        </div>

        <div class="stage" id="stage">
            <span class="stage-badge" id="methodNote">Screen print • 2 spot colors</span>

            <div class="mock" id="mock">
                <svg viewBox="0 0 400 400" class="shirt-svg" role="img" aria-label="T-shirt mockup">
                    <defs>
                        <filter id="drop" x="-20%" y="-20%" width="140%" height="150%">
                            <feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#6c7aa6" flood-opacity=".28"/>
                        </filter>
                    </defs>
                    <path id="shirtBody" class="shirt" filter="url(#drop)"
                          d="M150 28 Q200 62 250 28 L332 62 L372 150 L316 172 L306 150 L306 372 L94 372 L94 150 L84 172 L28 150 L68 62 Z"/>
                    <path class="collar" d="M150 28 Q200 66 250 28 Q200 12 150 28Z"/>

                    <g id="printArea">
                        <rect class="print-box" id="printBox" x="118" y="108" width="164" height="132"/>
                        <g class="handle"><rect x="114" y="104" width="8" height="8"/><rect x="278" y="104" width="8" height="8"/>
                           <rect x="114" y="236" width="8" height="8"/><rect x="278" y="236" width="8" height="8"/></g>

                        <g id="emblemLayer" class="layer-art">
                            <path id="emblem" d="M168 130 q8 -9 16 0 t16 0 t16 0 t16 0" fill="none" stroke="#5aa58f" stroke-width="3.2" stroke-linecap="round"/>
                        </g>
                        <g id="textLayer" class="layer-art">
                            <path id="arc1" fill="none"/><path id="arc2" fill="none"/>
                            <text id="line1" class="art-text" text-anchor="middle"><textPath href="#arc1" startOffset="50%"></textPath></text>
                            <text id="line2" class="art-text" text-anchor="middle"><textPath href="#arc2" startOffset="50%"></textPath></text>
                            <text id="est" x="200" y="226" text-anchor="middle" class="est">EST. 1994</text>
                        </g>
                    </g>
                    <text id="areaLabel" class="area-label" x="200" y="262" text-anchor="middle">Chest Area • 10.5" × 8.2"</text>
                </svg>
                <div class="gridlines" id="gridlines"></div>
            </div>

            <div class="active-model">Active model: <strong id="activeModel">Heavyweight Crew • Optic White</strong></div>
        </div>

        <div class="stats">
            <div class="card stat"><small>Print-safe area</small><strong>3000 × 2400 px</strong></div>
            <div class="card stat"><small>Color profile</small><strong>CMYK / sRGB sync</strong></div>
            <div class="card stat"><small>Vendors online</small><strong><span id="vendors">24</span> active makers</strong></div>
        </div>
    </section>

    {{-- ============ RIGHT: TEXT & SUMMARY ============ --}}
    <aside class="right">
        <div class="card panel">
            <div class="card-head"><h2>Text &amp; Style</h2><span class="tag">LAYER 1</span></div>

            <div class="label">TEXT STRING</div>
            <input class="field" id="textInput" value="COASTAL RUN CLUB" maxlength="40">

            <div class="label-row"><span class="label">FONT FAMILY</span><span class="accent small">Bold 700</span></div>
            <select class="field" id="fontSelect">
                @foreach ($fonts as $f) <option>{{ $f }}</option> @endforeach
            </select>

            <div class="label-row"><span class="label">FILL TONE</span><span class="accent small" id="fillHex">#0F1B33</span></div>
            <div class="fills" id="fills">
                @foreach ($fills as $i => $f)
                    <button class="fill {{ $i === 0 ? 'selected' : '' }}" style="--c: {{ $f }}" data-hex="{{ strtoupper($f) }}" aria-label="{{ $f }}"></button>
                @endforeach
            </div>

            <div class="label-row sl"><span>Size</span><span class="accent" id="sizeVal">42 pt</span></div>
            <input type="range" id="sizeRange" min="16" max="72" value="42">
            <div class="label-row sl"><span>Arch / Curvature</span><span class="accent" id="archVal">14°</span></div>
            <input type="range" id="archRange" min="-40" max="40" value="14">

            <div class="label-row"><span class="label">ACTIVE LAYERS</span><span class="accent small" id="layerCount">2</span></div>
            <div class="layers">
                <div class="layer active" data-layer="textLayer"><b>T</b><span id="layerText">COASTAL RUN CLUB</span><button class="eye on" aria-label="Toggle text layer"></button></div>
                <div class="layer" data-layer="emblemLayer"><b>▣</b><span id="layerFile">wave_emblem.svg</span><button class="eye on" aria-label="Toggle artwork layer"></button></div>
            </div>
        </div>

        <div class="card panel summary">
            <div class="label">LIVE SPEC SUMMARY</div>
            <div class="price"><strong id="price">$11.45</strong><span>/ pc • {{ $quantity }} pcs</span></div>
            <p class="muted">Estimated production target for screen print, tiered vendor discovery.</p>
            <div class="check" id="check">&#10003; Vector passes 300 DPI screen mesh rule</div>
            <button class="btn btn-primary block" id="previewBtn">Preview Design &rarr;</button>
            <button class="btn btn-soft block" data-save>Save Draft</button>
            <p class="next">Next: Step 2 • 3D mockup &amp; placement check</p>
        </div>
    </aside>
</main>

@endsection
