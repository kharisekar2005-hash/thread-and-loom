@props([
    'title' => 'Admin Portal — VastraLoom',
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
<body class="min-h-screen bg-ivory text-ink antialiased">
    @auth
        @if(auth()->user()->isAdmin())
            <header class="bg-ink text-ivory border-b border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-6">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-crimson text-white flex items-center justify-center font-editorial font-semibold">V</span>
                            <span class="font-editorial text-lg">VastraLoom Admin</span>
                        </a>
                        <nav class="flex flex-wrap items-center gap-4 text-sm text-ivory/80">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-white {{ request()->routeIs('admin.dashboard') ? 'text-white font-semibold underline underline-offset-4' : '' }}">Dashboard</a>
                            <a href="{{ route('admin.products.index') }}" class="hover:text-white {{ request()->routeIs('admin.products.*') ? 'text-white font-semibold underline underline-offset-4' : '' }}">Products</a>
                            <a href="{{ route('admin.categories.index') }}" class="hover:text-white {{ request()->routeIs('admin.categories.*') ? 'text-white font-semibold underline underline-offset-4' : '' }}">Categories</a>
                            <a href="{{ route('admin.orders.index') }}" class="hover:text-white {{ request()->routeIs('admin.orders.*') ? 'text-white font-semibold underline underline-offset-4' : '' }}">Orders</a>
                            <a href="{{ route('home') }}" class="hover:text-zari text-zari/90">Storefront &rarr;</a>
                        </nav>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="hidden sm:inline text-ivory/70">{{ auth()->user()->name }}</span>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full border border-white/20 px-4 py-1.5 text-xs uppercase tracking-wider hover:bg-white/10 transition">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </header>
        @endif
    @endauth

    @if(session('status'))
        <div class="bg-peacock text-ivory text-sm px-4 py-2.5 text-center">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-crimson/10 border-b border-crimson/25 text-crimson text-sm px-4 py-2.5 text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>
</body>
</html>
