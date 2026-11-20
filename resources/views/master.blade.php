<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-white shadow-md">
        <nav class="mx-auto flex items-center justify-between p-4">
            <div>
                <a href="{{ route('home') }}">
                    <img src="{{ asset('craftymanLogo.svg') }}" alt="Craftyman Logo" class="h-5">
                </a>
            </div>
            <div>
                <ul class="flex items-center space-x-6">
                    <li><a href="{{ route('home') }}" class="text-black hover:text-emerald-600 font-medium hover:font-bold">Home</a></li>
                    <li><a href="{{ route('design-studio') }}" class="text-black hover:text-emerald-600 font-medium hover:font-bold">Design Studio</a></li>
                    <li><a href="{{ route('vendors') }}" class="text-black hover:text-emerald-600 font-medium hover:font-bold">Explore Vendors</a></li>
                    <li><a href="{{ route('price-comparison') }}" class="text-black hover:text-emerald-600 font-medium hover:font-bold">Price Comparison</a></li>
                    <li><a href="{{ route('home') }}" class="text-black hover:text-emerald-600 font-medium hover:font-bold">How it Works</a></li>
                </ul>
            </div>
            <div class="justify-self-end">
                <a href="{{ route('design-studio') }}" class="px-4 py-2 bg-emerald-300 text-white white rounded-lg font-bold border-2 border-white hover:bg-white hover:text-emerald-300 hover:border-1 hover:border-gray-300">Start Designing</a>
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
                    <li><a href="" class="hover:text-emerald-600 hover:font-bold">Terms</a></li>
                    <li><a href="" class="hover:text-emerald-600 hover:font-bold">Privacy</a></li>
                    <li><a href="" class="hover:text-emerald-600 hover:font-bold">Vendor Partnership</a></li>
                    <li><a href="" class="hover:text-emerald-600 hover:font-bold">FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
</body>
</html>