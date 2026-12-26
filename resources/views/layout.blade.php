<!doctype html>
<html lang="en-IN">
<head>
    {{-- ?v= changes whenever a file is edited, so browsers never show an old version. --}}
    {{-- On the home page the links only scroll. From other pages they open the home page first. --}}
    @php $home = request()->routeIs('home') ? '' : route('home').'/'; @endphp
    @php $file = fn ($path) => asset($path).'?v='.@filemtime(public_path($path)); @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Momos Junction, Mohali</title>
    <meta name="description" content="Momos, tandoori plates and rolls in Phase 3B2, Mohali. Open {{ config('restaurant.hours.text') }}. See the menu, find our two counters or call the shop.">
    <meta name="theme-color" content="#00753a">
    @if(config('restaurant.static'))
        {{-- The free demo copy must not compete with the real site on Google. --}}
        <meta name="robots" content="noindex">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Momos Junction, Phase 3B2, Mohali">
    <meta property="og:description" content="Momos, tandoori plates and rolls. Open {{ config('restaurant.hours.text') }}.">
    <meta property="og:image" content="{{ $file('images/share.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ $file('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ $file('images/apple-touch-icon.png') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/stardos-stencil-latin-700-normal.woff2') }}">
    <link rel="stylesheet" href="{{ $file('css/site.css') }}">
    @yield('metadata')
</head>
<body>
    <a href="#main" class="skip">Skip to content</a>

    {{-- One bar: the shop's signboard on the left, links on the right. It gets smaller on scroll. --}}
    <header class="site-header">
        <div class="wrap bar">
            <a class="signboard" href="{{ route('home') }}">
                <img src="{{ $file('images/banner.webp') }}" width="1800" height="334" alt="Momos Junction">
            </a>
            <button type="button" class="nav-button" aria-expanded="false" aria-controls="nav" hidden>Menu</button>
            <nav id="nav" aria-label="Main">
                <a href="{{ $home }}#menu">Our food</a>
                <a href="{{ $home }}#reviews">Reviews</a>
                <a href="{{ $home }}#visit">Find us</a>
                <a href="{{ route('contact', ['about' => 'franchise']) }}">Franchise</a>
                <a href="{{ route('contact') }}" class="button">Contact us</a>
            </nav>
        </div>
    </header>

    <main id="main">@yield('content')</main>

    <footer class="site-footer">
        <div class="wrap footer-top">
            <div class="footer-brand">
                <img loading="lazy" src="{{ $file('images/banner.webp') }}" width="1800" height="334" alt="Momos Junction">
                <p>Momos, tandoori plates and rolls in Phase 3B2, Mohali. Open {{ config('restaurant.hours.text') }}.</p>
            </div>
            <nav aria-label="Footer">
                <h2>Explore</h2>
                <a href="{{ $home }}#menu">Our food</a>
                <a href="{{ $home }}#reviews">Reviews</a>
                <a href="{{ $home }}#visit">Find us</a>
            </nav>
            <nav aria-label="Business">
                <h2>Get in touch</h2>
                <a href="{{ route('contact') }}">Talk to the owner</a>
                <a href="{{ route('contact', ['about' => 'franchise']) }}">Open a franchise</a>
                <a href="{{ config('restaurant.instagram') }}">Instagram</a>
            </nav>
        </div>
        <div class="wrap footer-end">
            <span>© {{ date('Y') }} Momos Junction</span>
            <a href="{{ route('privacy') }}">Privacy</a>
        </div>
    </footer>

    {{-- Phones only: the menu, the shop and the phone number stay one tap away. --}}
    <nav class="order-bar" aria-label="Quick links">
        <a href="{{ $home }}#menu">Menu</a>
        <a href="tel:+91{{ str_replace(' ', '', config('restaurant.outlets.0.phone')) }}">Call</a>
        @if(config('restaurant.whatsapp'))
            <a href="https://wa.me/{{ config('restaurant.whatsapp') }}">WhatsApp</a>
        @endif
        <a href="{{ config('restaurant.outlets.0.map') }}">Directions</a>
    </nav>
    <script src="{{ $file('js/site.js') }}" defer></script>
</body>
</html>
