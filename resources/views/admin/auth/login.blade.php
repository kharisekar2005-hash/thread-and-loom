<x-layouts.admin title="Admin Sign In — VastraLoom">
    <div class="max-w-md mx-auto mt-10 sm:mt-16">
        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-10 h-10 rounded-full bg-ink text-ivory flex items-center justify-center font-editorial text-lg font-semibold">V</span>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.2em] text-zari font-semibold">Restricted Access</p>
                    <h1 class="font-editorial text-2xl font-medium text-ink">VastraLoom Admin Portal</h1>
                </div>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="admin_email" class="block text-sm font-medium text-ink mb-1">Administrator Email</label>
                    <input
                        id="admin_email"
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
                    <label for="admin_password" class="block text-sm font-medium text-ink mb-1">Password</label>
                    <input
                        id="admin_password"
                        name="password"
                        type="password"
                        required
                        class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson"
                    >
                </div>

                <button type="submit" class="w-full rounded-full bg-ink text-ivory py-3 text-sm font-medium hover:bg-crimson transition">
                    Sign In to Admin Portal
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-linen text-center">
                <a href="{{ route('home') }}" class="text-xs text-muted hover:text-crimson">&larr; Return to Storefront</a>
            </div>
        </div>
    </div>
</x-layouts.admin>
