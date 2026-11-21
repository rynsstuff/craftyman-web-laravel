@extends('master')
@section('title', 'Design Builder')
@section('content')
  <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Design Studio — Craftyman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@700&family=Playfair+Display:wght@700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-studio.css') }}">
</head>
<body>
<header class="topbar">
    <a class="logo" href="/">Craftyman</a>
    <nav>
        <a href="#">Home</a>
        <a href="#" class="active">Design Studio</a>
        <a href="#">Explore Vendors</a>
        <a href="#">Price Comparison</a>
        <a href="#">How it Works</a>
    </nav>
    <a class="btn btn-primary" href="#">Start Designing</a>
</header>

<div class="subbar">
    <div class="crumbs">
        <a href="/">Home</a><span>/</span><strong>{{ $project['name'] }}</strong>
        <em class="pill">Draft {{ $project['version'] }}</em>
    </div>
    <div class="steps">
        <span class="step-label">STEP 1 OF 5</span><strong>Design Studio</strong>
        <div class="bars"><i class="on"></i><i></i><i></i><i></i><i></i></div>
    </div>
    <div class="actions">
        <button class="btn btn-soft" id="undo" disabled>Undo</button>
        <button class="btn btn-soft" id="redo" disabled>Redo</button>
        <button class="btn btn-soft" data-save>Save Draft</button>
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

<footer class="footer">
    <p>Craftyman is an independent design &amp; vendor discovery platform. Orders, payments, and printing fulfillment are executed directly with selected vendors.</p>
    <nav><a href="#">Terms</a><a href="#">Privacy</a><a href="#">Vendor Partnership</a><a href="#">FAQs</a></nav>
</footer>

<div class="toast" id="toast" role="status"></div>

<script>
    window.STUDIO = {
        quantity: {{ $quantity }},
        draftUrl: @json(route('design.draft')),
    };
</script>
<script src="{{ asset('js/design-studio.js') }}" defer></script>
</body>
</html>
@endsection
