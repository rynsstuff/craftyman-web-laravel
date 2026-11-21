@extends('master')
@section('title', 'Home')
@section('content')
@php
    $steps = [
        [
            'number' => '01',
            'title' => 'Design Your Shirt',
            'text' => 'Pick a model and color, then add text or upload your logo in our visual editor',
            'icon' => 'M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z'
        ],
        [
            'number' => '02',
            'title' => 'Compare Vendors',
            'text' => 'See estimated prices from our partner vendors side by side before you decide.',
            'icon' => 'M9 17v-6m4 6V7m4 10v-3M4 21h16a1 1 0 001-1V4a1 1 0 00-1-1H4a1 1 0 00-1 1v16a1 1 0 001 1z'
        ],
        [
            'number' => '03',
            'title' => 'Order Directly',
            'text' => 'Take your finished design to the vendor you picked and order straight from them',
            'icon' => 'M5 13l4 4L19 7'
        ]
    ];
    $features = [
        [
            'title' => 'Design Freedom',
            'text' => 'Move, resize and rotate text and images freely on the shirt.',
            'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5z'
        ],
        [
            'title' => 'Price Transparency',
            'text' => 'Every estimate shows what you pay per unit, no hidden setup fees.',
            'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1'
        ],
        [
            'title' => 'Vendor Discovery',
            'text' => 'Browse vendors by product, specialty, and pricing in one place.',
            'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'
        ],
    ];
@endphp

    <section class="bg-surface">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 md:grid-cols-2">
            <div class="text-center md:text-left">
                <h1 class="text-5xl font-extrabold text-navy">
                    Customize <span class="text-brand">!</span>
                </h1>
                <p class="mx-auto mt-6 max-w-md text-lg text-gray-600">
                    Design your own custom T-shirt, see it on a mockup and get a price estimate in minutes.
                </p>
                <a href="{{ route('design-studio') }}" class="mt-8 inline-block rounded-lg bg-brand px-6 py-3 font-bold text-white hover:bg-brand-dark ">
                    Start Designing
                </a>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-lg">
                <div class="grid grid-cols-3 gap-4">
                    @foreach ($featuredProducts as $product)
                        <div class="rounded-2xl p-3 {{ $product['featured'] ? 'ring-2 ring-brand' : '' }}" style="background-color: {{ $product['bg_color'] }}">
                            <svg viewBox="0 0 100 100" class="mx-auto h-24 w-24" aria-hidden="true">
                                <path d="M35 10 L10 25 L20 40 L30 35 L30 90 L70 90 L70 35 L80 40 L90 25 L65 10 Q50 22 35 10 Z"
                                fill="{{ $product['shirt_color'] }}" />
                            </svg>
                        </div>
                    @endforeach
                </div>
                    <div class="mt-4 grid grid-cols-3 gap-4">
                    @foreach ($featuredProducts as $product )
                        <div class="text-sm">
                            <p class="text-xs font-semibold uppercase text-brand-dark">{{$product['tag']}}</p>
                            <p class="font-bold">{{$product['name']}}</p>
                            <p class="text-gray-600">Rp{{ number_format($product['price'], 0, ',', '.') }}/unit</p>
                        </div>      
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section id="how-it-works" class="scroll-mt-4 bg-surface-alt">
        <div class="mx-auto max-w-6xl px-6 py-16">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-extrabold text-navy">From Idea to Print in 3 Simple Steps</h2>
                <p class="mt-4 text-gray-600">Eliminate vendor back-and-forth, opaque setup fees and sizing guesswork.</p>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($steps as $step)
                    <article class="relative rounded-2xl bg-white p-8 shadow-sm">
                        <span class="absolute right-6 top-4 text-4xl font-extrabold text-surface-alt">{{$step['number']}}</span>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-icon-tile text-brand-dark">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="{{ $step['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 text-xl font-bold text-navy">{{$step['title']}}</h3>
                        <p class="mt-2 text-gray-600">{{$step['text']}}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="bg-surface">
        <div class="mx-auto max-w-6xl px-6 py-16">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-extrabold text-navy">Built for precision Apparel Manufacturing</h2>
                <p class="mt-4 text-gray-600">Whether you are printing 12 shirts for an offsite or 5,000 tour tees, Craftyman keeps the process clear.</p>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($features as $feature)
                    <article class="rounded-2xl bg-white p-8 shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-icon-tile text-brand-dark">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="{{ $feature['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 text-xl font-bold text-navy">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-gray-600">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
                <article class="rounded-2xl bg-navy p-8 text-white shadow-sm">
                    <h3 class="text-xl font-bold">Zero Commission</h3>
                    <p class="mt-2 text-gray-300">Craftyman never takes a cut. You deal with vendors directly, at their own prices.</p>
                    <a href="{{ route('vendors') }}" class="mt-6 inline-block font-bold text-brand hover:underline">Explore vendors &rarr;</a>
                </article>
            </div>
        </div>
    </section>
@endsection