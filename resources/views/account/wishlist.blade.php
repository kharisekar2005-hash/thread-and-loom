<x-layouts.app title="Saved Wishlist — VastraLoom">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-linen">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Customer Account</p>
                <h1 class="font-editorial text-3xl font-medium text-ink">Saved Textiles</h1>
            </div>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('account.profile') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Profile &amp; Addresses</a>
                <a href="{{ route('account.orders') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Order History</a>
                <a href="{{ route('account.wishlist') }}" class="rounded-full bg-crimson text-ivory px-4 py-2 font-medium">Wishlist</a>
            </div>
        </div>

        @if($wishlists->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($wishlists as $wishlist)
                    <x-product-card :product="$wishlist->product" />
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-2xl border border-linen bg-white p-10 text-center">
                <p class="font-editorial text-xl text-ink mb-2">Your wishlist is empty</p>
                <p class="text-sm text-muted mb-5">Save sarees, fabrics, and dress materials while exploring our weaves.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                    Browse Collection
                </a>
            </div>
        @endif
    </section>
</x-layouts.app>
