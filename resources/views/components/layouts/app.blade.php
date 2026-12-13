@props([
    'title' => 'VastraLoom — Heritage Indian Textiles & Handloom Fabrics',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-ivory text-ink antialiased selection:bg-crimson/15 selection:text-crimson">
    {{-- Top Editorial Announcement Bar --}}
    <div class="bg-ink text-ivory text-xs tracking-wide">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <p class="font-medium">Direct from Master Looms · Handcrafted Indian Sarees, Fabrics &amp; Home Textiles</p>
            <div class="flex items-center gap-4 text-ivory/80">
                <span>Cash on Delivery Across India</span>
                <span class="hidden sm:inline">·</span>
                <a href="{{ route('shop.index') }}" class="hidden sm:inline underline underline-offset-4 hover:text-white">Explore New Looms</a>
            </div>
        </div>
    </div>

    {{-- Sticky Navigation Header --}}
    <header class="sticky top-0 z-40 bg-ivory/95 backdrop-blur border-b border-linen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-2 sm:gap-4">
                {{-- Mobile Hamburger --}}
                <button
                    type="button"
                    data-mobile-menu-toggle
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-ink hover:bg-sand"
                    aria-label="Open menu"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                {{-- Brand Mark --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-full bg-crimson text-ivory flex items-center justify-center font-editorial text-lg font-semibold tracking-tight">V</span>
                    <div class="leading-tight">
                        <span class="block font-editorial text-xl font-semibold tracking-tight text-ink">VastraLoom</span>
                        <span class="hidden sm:block text-[10px] uppercase tracking-[0.22em] text-muted">Heritage Textiles</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-ink/90">
                    <a href="{{ route('home') }}" class="hover:text-crimson transition {{ request()->routeIs('home') ? 'text-crimson font-semibold' : '' }}">Home</a>
                    <a href="{{ route('shop.index') }}" class="hover:text-crimson transition {{ request()->routeIs('shop.index') && !request('category') ? 'text-crimson font-semibold' : '' }}">Shop All</a>
                    @foreach($navCategories->take(4) as $navCat)
                        <a href="{{ route('shop.index', ['category' => $navCat->slug]) }}"
                           class="hover:text-crimson transition {{ request('category') === $navCat->slug ? 'text-crimson font-semibold' : '' }}">
                            {{ $navCat->name }}
                        </a>
                    @endforeach
                </nav>

                {{-- Desktop Search & Actions --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex items-center relative">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search silk, cotton, zari..."
                            class="w-48 lg:w-60 rounded-full border border-linen bg-white/80 pl-4 pr-9 py-1.5 text-sm placeholder:text-muted/70 focus:outline-none focus:border-crimson"
                        >
                        <button type="submit" class="absolute right-3 text-muted hover:text-crimson" aria-label="Search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                            </svg>
                        </button>
                    </form>

                    {{-- Mobile Search Icon --}}
                    <button type="button" data-mobile-search-toggle class="md:hidden p-2 rounded-full hover:bg-sand text-ink" aria-label="Toggle search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                        </svg>
                    </button>

                    {{-- Account / Auth Menu --}}
                    @auth
                        <div class="relative">
                            <button
                                type="button"
                                data-dropdown-toggle
                                class="inline-flex items-center gap-1.5 rounded-full border border-linen bg-white/80 px-3 py-1.5 text-sm font-medium hover:border-crimson transition"
                            >
                                <span class="w-5 h-5 rounded-full bg-sand text-crimson text-xs font-semibold flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            <div
                                data-dropdown-menu
                                class="hidden absolute right-0 mt-2 w-52 rounded-xl border border-linen bg-white shadow-lg py-2 z-50 text-sm"
                            >
                                <div class="px-4 py-2 border-b border-linen/70">
                                    <p class="font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-muted truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('account.profile') }}" class="block px-4 py-2 hover:bg-sand/70">My Profile &amp; Addresses</a>
                                <a href="{{ route('account.orders') }}" class="block px-4 py-2 hover:bg-sand/70">Order History</a>
                                <a href="{{ route('account.wishlist') }}" class="block px-4 py-2 hover:bg-sand/70">Saved Wishlist</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-crimson font-medium hover:bg-sand/70">Admin Dashboard</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-linen/70 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-crimson hover:bg-sand/70">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium border border-linen hover:border-crimson transition">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium bg-crimson text-ivory hover:bg-crimson-dark transition">
                            Register
                        </a>
                    @endauth

                    {{-- Shopping Bag --}}
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 rounded-full border border-linen bg-white/80 px-2 sm:px-3 py-1.5 text-sm font-medium hover:border-crimson transition" aria-label="Shopping bag">
                        <svg class="w-4 h-4 text-ink" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        <span class="hidden sm:inline">Bag</span>
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-crimson text-ivory text-xs font-semibold">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>

            {{-- Mobile Search Bar --}}
            <div data-mobile-search class="hidden md:hidden pb-3">
                <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search sarees, cotton, linen, SKU..."
                        class="flex-1 rounded-full border border-linen bg-white px-4 py-2 text-sm focus:outline-none focus:border-crimson"
                    >
                    <button type="submit" class="rounded-full bg-crimson px-4 py-2 text-sm font-medium text-ivory">Search</button>
                </form>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div data-mobile-menu class="hidden lg:hidden border-t border-linen bg-ivory px-4 py-4 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-[0.2em] text-muted font-semibold">Collections</span>
                <button type="button" data-mobile-menu-close class="text-sm text-muted hover:text-ink">Close</button>
            </div>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <a href="{{ route('home') }}" class="rounded-lg bg-white px-3 py-2 border border-linen">Home</a>
                <a href="{{ route('shop.index') }}" class="rounded-lg bg-white px-3 py-2 border border-linen">Shop All</a>
                @foreach($navCategories as $navCat)
                    <a href="{{ route('shop.index', ['category' => $navCat->slug]) }}" class="rounded-lg bg-white px-3 py-2 border border-linen">{{ $navCat->name }}</a>
                @endforeach
            </div>
            @guest
                <div class="flex gap-2 pt-2 border-t border-linen">
                    <a href="{{ route('login') }}" class="flex-1 text-center rounded-full border border-linen bg-white py-2 text-sm font-medium">Sign In</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center rounded-full bg-crimson text-ivory py-2 text-sm font-medium">Register</a>
                </div>
            @endguest
        </div>
    </header>

    {{-- Flash Status / Validation Banner --}}
    @if(session('status'))
        <div data-flash-banner class="bg-peacock text-ivory text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-4">
                <p>{{ session('status') }}</p>
                <button type="button" data-flash-close class="text-ivory/80 hover:text-white text-xs uppercase tracking-wider">Dismiss</button>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div data-flash-banner class="bg-crimson/10 border-b border-crimson/25 text-crimson text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-4">
                <p>{{ $errors->first() }}</p>
                <button type="button" data-flash-close class="text-xs uppercase tracking-wider">Dismiss</button>
            </div>
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-ink text-ivory/85 mt-16 border-t border-linen/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-8 h-8 rounded-full bg-crimson text-ivory flex items-center justify-center font-editorial font-semibold">V</span>
                    <span class="font-editorial text-xl text-white">VastraLoom</span>
                </div>
                <p class="text-sm text-ivory/70 leading-relaxed">
                    Celebrating authentic Indian handlooms, natural-dyed cottons, and heritage weaves sourced directly from artisan clusters across India.
                </p>
            </div>

            <div>
                <h3 class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-4">Categories</h3>
                <ul class="space-y-2 text-sm">
                    @foreach($navCategories as $navCat)
                        <li>
                            <a href="{{ route('shop.index', ['category' => $navCat->slug]) }}" class="hover:text-white transition">{{ $navCat->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-4">Customer Care</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">Browse All Textiles</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Shopping Bag</a></li>
                    @auth
                        <li><a href="{{ route('account.orders') }}" class="hover:text-white transition">Track My Orders</a></li>
                        <li><a href="{{ route('account.wishlist') }}" class="hover:text-white transition">Saved Wishlist</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Customer Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Create Account</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h3 class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-4">Delivery &amp; Portal</h3>
                <p class="text-sm text-ivory/70 mb-3">
                    Cash on Delivery available nationwide. Verified GSM &amp; loom specifications on every yard and weave.
                </p>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-xs uppercase tracking-wider text-zari hover:text-white">
                    Admin Portal &rarr;
                </a>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ivory/60">
                <p>&copy; {{ date('Y') }} VastraLoom Heritage Textiles. All rights reserved.</p>
                <p>Built on Laravel {{ app()->version() }} · Handcrafted Textile Storefront</p>
            </div>
        </div>
    </footer>
</body>
</html>
