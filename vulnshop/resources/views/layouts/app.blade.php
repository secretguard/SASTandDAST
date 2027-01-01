<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VulnShop | @yield('title', 'Home')</title>
    <link rel="icon" href="/images/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/store.css">
</head>
<body>
<div class="promo">Free delivery on orders over ₹999</div>
<header class="top">
    <div class="wrap">
        <a href="/" class="brand"><img src="/images/logo.svg" width="34" height="34" alt="">VulnShop</a>
        <form action="/products/search" method="GET" class="find" role="search">
            <input type="text" name="q" placeholder="Search products" aria-label="Search products" value="{{ request('q') }}">
            <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.500"/><path d="m16 16 4.500 4.500"/></svg></button>
        </form>
        <nav class="acts" aria-label="Your account">
            @if(session('user_id'))
                <a href="/orders" aria-label="My Orders"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 8 4.300v9.400L12 21l-8-4.300V7.300z"/><path d="m4.300 7.500 7.700 4 7.700-4M12 11.500V21"/></svg><span class="t">My Orders</span></a>
                <a href="/dashboard" aria-label="Account"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.500 20.500c.8-4 3.700-6 7.500-6s6.700 2 7.500 6"/></svg><span class="t">{{ Str::before(session('user_name') ?? 'Account', ' ') }}</span></a>
            @else
                <a href="/login"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.500 20.500c.8-4 3.700-6 7.500-6s6.700 2 7.500 6"/></svg>Sign in</a>
            @endif
            <a href="/cart" aria-label="Cart"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2.500l2.300 11h10.400L20.500 7.500H6.300"/><circle cx="9" cy="19.500" r="1.400"/><circle cx="17" cy="19.500" r="1.400"/></svg><span class="t">Cart</span><span class="count" id="cart-count" hidden>0</span></a>
        </nav>
    </div>
</header>
<nav class="cats" aria-label="Categories">
    <div class="wrap">
        <a href="/products">All products</a>
        @foreach(array_keys(App\Support\Catalogue::CATEGORIES) as $category)
            <a href="/products?category={{ urlencode($category) }}">{{ $category }}</a>
        @endforeach
    </div>
</nav>

<main>
    <div class="wrap">
        @if(session('success'))
            <div class="alert ok" role="status" @if(session('success') === 'Order placed!') data-order-placed @endif>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert err" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</main>

<footer>
    <div class="wrap">
        <div class="cols">
            <div><b>VulnShop</b>Headphones, desk gear and smart home kit, delivered across India.</div>
            <div><b>Shop</b><a href="/products">All products</a><a href="/cart">Cart</a><a href="/orders">My Orders</a></div>
            <div><b>Help</b><a href="/profile">Your account</a><a href="https://sarathg.me/pandora.html?utm_source=pandora-app&amp;utm_medium=referral&amp;utm_campaign=pandora-app#labs" target="_blank" rel="noopener">Lab guide</a></div>
        </div>
        <p class="build">
            VulnShop v1.0 &nbsp;|&nbsp; Laravel {{ app()->version() }} &nbsp;|&nbsp; PHP {{ phpversion() }}
            &nbsp;|&nbsp; {{ $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' }}
        </p>
    </div>
</footer>
<div id="toast" role="status"></div>
<script src="/js/store.js"></script>
</body>
</html>
