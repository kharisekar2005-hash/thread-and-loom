<x-layouts.app title="Create Account — VastraLoom">
    <section class="max-w-md mx-auto px-4 py-14 sm:py-20">
        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 shadow-xs">
            <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-2">Join VastraLoom</p>
            <h1 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mb-2">Create Your Account</h1>
            <p class="text-sm text-muted mb-6">Save your favourite weaves, track COD deliveries, and check out faster.</p>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-ink mb-1">Full Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-ink mb-1">Email Address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-ink mb-1">Phone Number <span class="text-muted font-normal">(optional)</span></label>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        value="{{ old('phone') }}"
                        placeholder="+91 98..."
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                    @error('phone')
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                </div>

                <button type="submit" class="w-full rounded-full bg-crimson py-3 text-sm font-medium text-ivory hover:bg-crimson-dark transition">
                    Create Account
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-linen text-center text-sm text-muted">
                Already have an account?
                <a href="{{ route('login') }}" class="text-crimson font-medium hover:underline">Sign in</a>
            </p>
        </div>
    </section>
</x-layouts.app>
