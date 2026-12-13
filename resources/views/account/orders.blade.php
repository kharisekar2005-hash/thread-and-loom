<x-layouts.app title="Order History — VastraLoom">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-linen">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Customer Account</p>
                <h1 class="font-editorial text-3xl font-medium text-ink">Order History</h1>
            </div>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('account.profile') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Profile &amp; Addresses</a>
                <a href="{{ route('account.orders') }}" class="rounded-full bg-crimson text-ivory px-4 py-2 font-medium">Order History</a>
                <a href="{{ route('account.wishlist') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Wishlist</a>
            </div>
        </div>

        <div class="mt-8 space-y-4">
            @forelse($orders as $order)
                <div class="rounded-2xl border border-linen bg-white p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-semibold text-ink">{{ $order->order_number }}</span>
                            <span class="rounded-full bg-sand px-3 py-0.5 text-xs font-medium capitalize text-ink">{{ $order->status }}</span>
                            <span class="rounded-full bg-peacock/10 px-3 py-0.5 text-xs font-medium uppercase text-peacock">{{ $order->payment_method }}</span>
                        </div>
                        <p class="text-xs text-muted">
                            Placed on {{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}
                            · {{ $order->items->sum('quantity') }} item(s)
                            · Deliver to {{ $order->shipping_city }}, {{ $order->shipping_state }}
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-lg font-semibold text-ink">&#8377;{{ number_format((float) $order->total, 2) }}</span>
                        <a href="{{ route('account.orders.show', $order) }}" class="rounded-full border border-linen px-4 py-2 text-xs font-medium hover:border-crimson hover:text-crimson transition">
                            View Details
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-linen bg-white p-10 text-center">
                    <p class="font-editorial text-xl text-ink mb-2">No orders yet</p>
                    <p class="text-sm text-muted mb-5">Browse our handloom sarees, cotton yardage, and dress materials to place your first Cash on Delivery order.</p>
                    <a href="{{ route('shop.index') }}" class="inline-flex rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                        Explore Collection
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </section>
</x-layouts.app>
