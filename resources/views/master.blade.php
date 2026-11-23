<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Syne:wght@700&family=Playfair+Display:wght@700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    @php
        // 'match' adalah pola nama route yang membuat menu ini dianggap aktif.
        // Tanda * artinya "apa pun setelahnya", jadi halaman detail ikut menyalakan menunya.
        $navLinks = [
            ['label' => 'Home',             'route' => 'home',             'match' => 'home'],
            ['label' => 'Design Studio',    'route' => 'design-studio',    'match' => 'design-*'],
            ['label' => 'Explore Vendors',  'route' => 'vendors',          'match' => 'vendor*'],
            ['label' => 'Price Comparison', 'route' => 'price-comparison', 'match' => 'price-comparison'],
        ];
    @endphp
<body class="bg-page">
        <header class="bg-white shadow-md">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between p-4">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('craftymanLogo.png') }}" alt="Craftyman Logo" class="h-12">
            </a>
            <button type="button" id="menuBtn" aria-label="Toggle menu" aria-expanded="false"
                    class="grid size-10 place-items-center rounded-lg text-navy hover:bg-surface md:hidden">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div id="mobileMenu" class="hidden w-full pt-3 md:contents">
                <ul class="md:flex md:items-center md:space-x-6">
                    @foreach ($navLinks as $link)
                        @php $active = request()->routeIs($link['match']); @endphp
                        <li>
                            <a href="{{ route($link['route']) }}"
                               @if ($active) aria-current="page" @endif
                               class="block py-2 font-medium hover:text-brand md:py-0 {{ $active ? 'font-bold text-brand' : 'text-black' }}">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('home') }}#how-it-works" class="block py-2 font-medium text-black hover:text-brand md:py-0">How it Works</a>
                    </li>
                </ul>
                <a href="{{ route('design-studio') }}"
                   class="mt-3 block rounded-lg bg-brand px-4 py-2 text-center font-bold text-white hover:bg-brand-dark md:mt-0 md:inline-block">
                    Start Designing
                </a>
            </div>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <footer class="bg-white border-t border-gray-200 py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            <div class="max-w-md">
                <p class="text-gray-600 text-sm leading-relaxed">
                    Craftyman is an independent design and vendor discovery platform. 
                    Orders, payments, and printing fulfillment are executed directly with 
                    selected vendors.
                </p>
            </div>
            <div class="md:justify-self-end">
                <ul class="flex flex-wrap gap-6 text-sm font-medium text-gray-800">
                    <li><a href="#" class="hover:text-emerald-600 hover:font-bold">Terms</a></li>
                    <li><a href="#" class="hover:text-emerald-600 hover:font-bold">Privacy</a></li>
                    <li><a href="#" class="hover:text-emerald-600 hover:font-bold">Vendor Partnership</a></li>
                    <li><a href="#" class="hover:text-emerald-600 hover:font-bold">FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
@stack('scripts')
</body>
</html>