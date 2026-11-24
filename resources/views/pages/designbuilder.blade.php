@extends('master')
@section('title', 'Design Builder')
@section('content')
    <div class="border-b border-surface-alt bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-brand-dark">Home</a>
                <span>/</span>
                <strong id="projectName" class="text-navy">{{ $project['name'] }}</strong>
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
    <div class="mx-auto grid max-w-7xl gap-6 px-6 py-8 lg:grid-cols-[20rem_minmax(0,1fr)_21rem]">
        <aside class="self-start rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-extrabold text-navy">Garment</h2>
            <span class="rounded-full bg-brand/15 px-3 py-1 text-xs font-semibold text-brand-dark">215 GSM</span>
        </div>
                <div class="mt-6 text-xs font-bold uppercase tracking-wide text-gray-500">Design Name</div>
        <input id="designName" maxlength="40" placeholder="{{ $project['name'] }}"
               class="mt-2 w-full rounded-xl bg-surface px-4 py-3 text-sm font-semibold text-navy outline-none focus:ring-2 focus:ring-brand">
        <div class="mt-6 flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wide text-gray-500">1. Style</span>
            <span class="text-xs font-semibold text-brand-dark">{{ count($styles) }} options</span>
        </div>
        <div id="styleList" class="mt-3 space-y-2">
            @foreach ($styles as $i => $s)
                <button type="button" data-style="{{ $s['id'] }}" data-price="{{ $s['price'] }}" data-model="{{ $s['model'] }}"
                        class="group flex w-full items-center gap-3 rounded-xl border border-transparent bg-surface px-4 py-3 text-left text-sm selected:border-brand selected:bg-brand/10 {{ $i === 0 ? 'selected' : '' }}">
                    <span class="size-4 shrink-0 rounded-full border-2 border-gray-300 group-[.selected]:border-brand group-[.selected]:bg-brand"></span>
                    <span class="grow font-semibold text-navy">{{ $s['name'] }}</span>
                    <span class="text-gray-500">Rp {{ number_format($s['price'], 0, ',', '.') }}/pc</span>
                </button>
            @endforeach
        </div>
        <div class="mt-6 flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wide text-gray-500">2. Base Color</span>
            <span id="colorName" class="text-xs font-semibold text-brand-dark">Optic White</span>
        </div>
        <div id="baseColors" class="mt-3 flex flex-wrap gap-3">
            @foreach ($colors as $i => $c)
                <button type="button" style="--c: {{ $c['hex'] }}" data-hex="{{ $c['hex'] }}" data-name="{{ $c['name'] }}" aria-label="{{ $c['name'] }}"
                        class="swatch size-9 rounded-full border border-gray-300 bg-(--c) ring-brand ring-offset-2 selected:ring-2 {{ $i === 0 ? 'selected' : '' }}"></button>
            @endforeach
        </div>
        <div class="mt-6">
            <span class="text-xs font-bold uppercase tracking-wide text-gray-500">3. Production Method</span>
        </div>
        <div id="methods" class="relative mt-3 flex rounded-xl bg-surface p-1">
            <span class="thumb absolute bottom-1 left-1 top-1 rounded-lg bg-brand transition-all duration-300"></span>
            @foreach ($methods as $m)
                <button type="button" data-method="{{ $m['id'] }}" data-adder="{{ $m['adder'] }}" data-note="{{ $m['note'] }}"
                        class="relative z-10 flex-1 rounded-lg py-2 text-sm font-semibold text-gray-600 transition-colors is-active:text-white {{ $m['id'] === 'Screen' ? 'active' : '' }}">
                    {{ $m['id'] }}
                </button>
            @endforeach
        </div>
        <div class="mt-6 flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wide text-gray-500">4. Artwork</span>
            <span class="text-xs font-semibold text-brand-dark">SVG / PNG</span>
        </div>
        <!-- Artwork Placement Controls -->
        <div class="mt-6 rounded-xl bg-surface p-4">

            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">
                Artwork Placement
            </div>

            <p class="mt-1 text-xs text-gray-500">
                Adjust your uploaded artwork inside the print area.
            </p>

            <!-- Horizontal Position -->
            <div class="mt-4 flex items-center justify-between text-sm">
                <label for="artXRange" class="text-navy">
                    Horizontal Position
                </label>
                <span id="artXVal" class="font-semibold text-brand-dark">0</span>
            </div>

            <input
                type="range"
                id="artXRange"
                min="-60"
                max="60"
                value="0"
                class="mt-2 w-full accent-brand"
            >

            <!-- Vertical Position -->
            <div class="mt-4 flex items-center justify-between text-sm">
                <label for="artYRange" class="text-navy">
                    Vertical Position
                </label>
                <span id="artYVal" class="font-semibold text-brand-dark">0</span>
            </div>

            <input
                type="range"
                id="artYRange"
                min="-60"
                max="60"
                value="0"
                class="mt-2 w-full accent-brand"
            >

            <!-- Scale -->
            <div class="mt-4 flex items-center justify-between text-sm">
                <label for="artScaleRange" class="text-navy">
                    Scale
                </label>
                <span id="artScaleVal" class="font-semibold text-brand-dark">
                    100%
                </span>
            </div>

            <input
                type="range"
                id="artScaleRange"
                min="25"
                max="400"
                value="100"
                class="mt-2 w-full accent-brand"
            >

        </div>
        <label id="dropzone" class="mt-3 block cursor-pointer rounded-2xl border-2 border-dashed border-brand/50 p-5 text-center dragging:bg-brand/10">
            <input type="file" id="fileInput" accept=".svg,.png" hidden>
            <strong class="block text-navy">Drop file or browse</strong>
            <small class="text-xs text-gray-500">Vector outline recommended • min 300 DPI</small>
        </label>
        <div id="fileChip" class="mt-3 flex items-center justify-between gap-3 rounded-xl bg-brand/10 px-4 py-3 gone:hidden">
            <div class="min-w-0">
                <strong id="fileName" class="block truncate text-sm text-navy">wave_emblem.svg</strong>
                <small class="text-xs text-brand-dark">300 DPI • Print Ready</small>
            </div>
            <button type="button" id="fileRemove" aria-label="Remove file" class="shrink-0 text-xl text-gray-500 hover:text-navy">&times;</button>
        </div>
        </aside>
    <section class="min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-3 shadow-sm">
            <div id="viewTabs" class="relative flex rounded-xl bg-surface p-1">
                <span class="thumb absolute bottom-1 left-1 top-1 rounded-lg bg-brand transition-all duration-300"></span>
                <button type="button" data-view="front"
                        class="relative z-10 rounded-lg px-6 py-2 text-sm font-semibold text-gray-600 transition-colors is-active:text-white active">Front</button>
                <button type="button" data-view="back"
                        class="relative z-10 rounded-lg px-6 py-2 text-sm font-semibold text-gray-600 transition-colors is-active:text-white">Back</button>
                <button type="button" data-view="sleeve"
                        class="relative z-10 rounded-lg px-6 py-2 text-sm font-semibold text-gray-600 transition-colors is-active:text-white">Sleeve</button>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <button type="button" id="zoomOut" aria-label="Zoom out"
                        class="grid size-8 place-items-center rounded-lg bg-surface text-navy hover:bg-surface-alt">&minus;</button>
                <span id="zoomVal" class="w-12 text-center font-semibold text-navy">100%</span>
                <button type="button" id="zoomIn" aria-label="Zoom in"
                        class="grid size-8 place-items-center rounded-lg bg-surface text-navy hover:bg-surface-alt">+</button>
                <button type="button" id="gridBtn"
                        class="rounded-lg bg-surface px-3 py-1.5 font-semibold text-gray-600 hover:bg-surface-alt is-on:bg-brand/15 is-on:text-brand-dark">Grid</button>
            </div>
        </div>
        <div id="stage" class="relative mt-6 rounded-2xl bg-surface-alt px-6 pb-6 pt-20">
            <span id="methodNote"
                  class="absolute left-5 top-5 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-navy shadow-sm">
                Screen print • 2 spot colors
            </span>

            <div id="mock" class="relative mx-auto aspect-square w-full max-w-md scale-(--z) transition-transform duration-300 [--z:1]">
                <svg viewBox="0 0 400 400" class="size-full" role="img" aria-label="T-shirt mockup">
                    <defs>
                        <filter id="drop" x="-20%" y="-20%" width="140%" height="150%">
                            <feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#6c7aa6" flood-opacity=".28"/>
                        </filter>
                    </defs>

                    <path id="shirtBody" class="fill-white stroke-slate-300" filter="url(#drop)"
                          d="M150 28 Q200 62 250 28 L332 62 L372 150 L316 172 L306 150 L306 372 L94 372 L94 150 L84 172 L28 150 L68 62 Z"/>
                    <path class="fill-slate-200" d="M150 28 Q200 66 250 28 Q200 12 150 28Z"/>

                    <g id="printArea" class="transition-opacity [&.off]:opacity-0">
                        <rect id="printBox" x="118" y="108" width="164" height="132"
                              class="fill-brand/10 stroke-brand [stroke-dasharray:5_4]"/>
                        <g class="handle fill-white stroke-brand">
                            <rect x="114" y="104" width="8" height="8"/><rect x="278" y="104" width="8" height="8"/>
                            <rect x="114" y="236" width="8" height="8"/><rect x="278" y="236" width="8" height="8"/>
                        </g>

                        <g id="emblemLayer" class="layer-art">
                            <path id="emblem" d="M168 130 q8 -9 16 0 t16 0 t16 0 t16 0" fill="none" stroke="#5aa58f" stroke-width="3.2" stroke-linecap="round"/>
                            <image id="artImage" class="hidden" x="140" y="110" width="120" height="42" preserveAspectRatio="xMidYMid meet"/>
                        </g>
                        <g id="textLayer" class="layer-art">
                            <path id="arc1" fill="none"/><path id="arc2" fill="none"/>
                            <text id="line1" class="art-text font-bold" text-anchor="middle"><textPath href="#arc1" startOffset="50%"></textPath></text>
                            <text id="line2" class="art-text font-bold" text-anchor="middle"><textPath href="#arc2" startOffset="50%"></textPath></text>
                            <text id="est" x="200" y="226" text-anchor="middle" class="fill-slate-500 text-[10px] tracking-[0.3em]">EST. 1994</text>
                        </g>
                    </g>
                    <text id="areaLabel" x="200" y="262" text-anchor="middle" class="fill-brand-dark text-[11px] font-semibold">Chest Area • 10.5" × 8.2"</text>
                </svg>

                <div id="gridlines"
                     class="pointer-events-none absolute inset-0 opacity-0 transition-opacity is-on:opacity-100 bg-[linear-gradient(to_right,rgba(11,31,54,.08)_1px,transparent_1px),linear-gradient(to_bottom,rgba(11,31,54,.08)_1px,transparent_1px)] bg-size-[24px_24px]"></div>
            </div>

            <div class="mx-auto mt-4 w-fit rounded-full bg-white px-5 py-2 text-sm text-gray-500">
                Active model: <strong id="activeModel" class="text-navy">Heavyweight Crew • Optic White</strong>
            </div>
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <small class="text-xs text-gray-500">Print-safe area</small>
                <strong class="mt-1 block text-navy">3000 × 2400 px</strong>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <small class="text-xs text-gray-500">Color profile</small>
                <strong class="mt-1 block text-navy">CMYK / sRGB sync</strong>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <small class="text-xs text-gray-500">Vendors online</small>
                <strong class="mt-1 block text-navy"><span id="vendors">24</span> active makers</strong>
            </div>
        </div>
    </section>
        <aside class="space-y-6">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-extrabold text-navy">Text &amp; Style</h2>
                <span class="rounded-full bg-icon-tile px-3 py-1 text-xs font-bold uppercase text-navy">Layer 1</span>
            </div>
            <div class="mt-6 text-xs font-bold uppercase tracking-wide text-gray-500">Text String</div>
                <input id="textInput" value="COASTAL RUN CLUB" maxlength="40"
                    class="mt-2 w-full rounded-xl bg-surface px-4 py-3 text-sm font-semibold text-navy outline-none focus:ring-2 focus:ring-brand">

            <div class="mt-5 flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Font Family</span>
                <span class="text-xs font-semibold text-brand-dark">Bold 700</span>
            </div>
            <select id="fontSelect"
                    class="mt-2 w-full rounded-xl bg-surface px-4 py-3 text-sm font-semibold text-navy outline-none focus:ring-2 focus:ring-brand">
                @foreach ($fonts as $f)
                    <option>{{ $f }}</option>
                @endforeach
            </select>
            <div class="mt-5 flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Fill Tone</span>
                <span id="fillHex" class="text-xs font-semibold text-brand-dark">#0F1B33</span>
            </div>
            <div id="fills" class="mt-3 flex gap-3">
                @foreach ($fills as $i => $f)
                    <button type="button" style="--c: {{ $f }}" data-hex="{{ strtoupper($f) }}" aria-label="{{ $f }}"
                            class="fill size-9 rounded-full border border-gray-300 bg-(--c) ring-brand ring-offset-2 selected:ring-2 {{ $i === 0 ? 'selected' : '' }}"></button>
                @endforeach
            </div>
            <div class="mt-5 flex items-center justify-between text-sm">
                <span class="text-navy">Size</span>
                <span id="sizeVal" class="font-semibold text-brand-dark">42 pt</span>
            </div>
            <input type="range" id="sizeRange" min="16" max="72" value="42" class="mt-2 w-full accent-brand">
            <div class="mt-4 flex items-center justify-between text-sm">
                <span class="text-navy">Arch / Curvature</span>
                <span id="archVal" class="font-semibold text-brand-dark">14°</span>
            </div>
            <input type="range" id="archRange" min="-40" max="40" value="14" class="mt-2 w-full accent-brand">

            <div class="mt-6 flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Active Layers</span>
                <span id="layerCount" class="text-xs font-semibold text-brand-dark">2</span>
            </div>
            <div class="mt-3 space-y-2">
                <div data-layer="textLayer"
                     class="layer flex items-center gap-3 rounded-xl bg-surface px-4 py-3 text-sm is-active:bg-brand/10 active">
                    <b class="text-navy">T</b>
                    <span id="layerText" class="grow truncate font-semibold text-navy">COASTAL RUN CLUB</span>
                    <button type="button" aria-label="Toggle text layer"
                            class="eye size-3.5 rounded-sm border border-gray-400 is-on:border-navy is-on:bg-navy on"></button>
                </div>
                <div data-layer="emblemLayer"
                     class="layer flex items-center gap-3 rounded-xl bg-surface px-4 py-3 text-sm is-active:bg-brand/10">
                    <b class="text-navy">▣</b>
                    <span id="layerFile" class="grow truncate font-semibold text-navy">wave_emblem.svg</span>
                    <button type="button" aria-label="Toggle artwork layer"
                            class="eye size-3.5 rounded-sm border border-gray-400 is-on:border-navy is-on:bg-navy on"></button>
                </div>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Live Spec Summary</div>
            <div class="mt-3 flex items-end gap-2">
                <strong id="price" class="text-4xl font-extrabold text-brand-dark">Rp 183.200</strong>
                <span class="pb-1 text-sm text-gray-500">/ pc • {{ $quantity }} pcs</span>
            </div>
            <p class="mt-3 text-sm text-gray-500">Estimated production target for screen print, tiered vendor discovery.</p>

            <div id="check" class="mt-4 rounded-lg bg-brand/10 px-4 py-3 text-sm font-semibold text-brand-dark">
                &#10003; Vector passes 300 DPI screen mesh rule
            </div>

            <button type="button" id="previewBtn"
                    class="mt-4 w-full rounded-xl bg-brand px-4 py-3 text-sm font-semibold text-white hover:bg-brand-dark">
                Preview Design &rarr;
            </button>
            <button type="button" data-save
                    class="mt-3 w-full rounded-xl bg-icon-tile px-4 py-3 text-sm font-semibold text-navy hover:bg-surface-alt">
                Save Draft
            </button>
            <p class="mt-4 text-xs text-gray-500">Next: Step 2 • 3D mockup &amp; placement check</p>
        </div>
    </aside>
</div>
    <div id="toast" role="status"
         class="pointer-events-none fixed bottom-6 left-1/2 -translate-x-1/2 rounded-xl bg-navy px-5 py-3 text-sm font-semibold text-white opacity-0 shadow-lg transition-opacity is-shown:opacity-100"></div>

    @push('scripts')
        <script>
            window.STUDIO = {
                quantity: @json($quantity),
                draftUrl: @json(route('design.draft')),
                draft: @json($draft),
                previewUrl: @json(route('design-preview')),
            };
        </script>
        @vite('resources/js/design-studio.js')
    @endpush
@endsection
