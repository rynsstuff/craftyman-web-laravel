<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <nav class="navigation-bar">
            <div class="logo"></div>
            <div class="nav-links">
                <ul class="menulist">
                    <li><a href="">Home</a></li>
                    <li><a href="">Design Studio</a></li>
                    <li><a href="">Explore Vendors</a></li>
                    <li><a href="">Price Comparison</a></li>
                    <li><a href="">How it Works</a></li>
                </ul>
            </div>
            <div class="start-design-btn"></div>
        </nav>
    </header>
    @yield('content')
    <footer>
        <div class="">
            <a href="">Craftyman is an independent design and vendor discovery platform. 
                Orders, payments, and printing fullfillment are executed directly with 
                selected vendors.</a>
        </div>
        <div>
            <ul>
                <li><a href="">Terms</a></li>
                <li><a href="">Privacy</a></li>
                <li><a href="">Vendor Partnership</a></li>
                <li><a href="">FAQ</a></li>
            </ul>
        </div>
    </footer>
</body>
</html>