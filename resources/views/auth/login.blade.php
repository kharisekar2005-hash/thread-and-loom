<x-layouts.app title="Sign In — VastraLoom">
    <section class="max-w-md mx-auto px-4 py-14 sm:py-20">
        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 shadow-xs">
            <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-2">Customer Account</p>
            <h1 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mb-2">Welcome Back</h1>
            <p class="text-sm text-muted mb-6">Sign in to manage your orders, saved fabrics, and shipping addresses.</p>

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-ink mb-1">Email Address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ink mb-1">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="rounded border-linen text-crimson focus:ring-crimson">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit" class="w-full rounded-full bg-crimson py-3 text-sm font-medium text-ivory hover:bg-crimson-dark transition">
                    Sign In
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-linen text-center text-sm text-muted">
                New to VastraLoom?
                <a href="{{ route('register') }}" class="text-crimson font-medium hover:underline">Create an account</a>
            </p>
        </div>
    </section>
</x-layouts.app>
