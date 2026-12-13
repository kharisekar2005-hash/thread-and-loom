<x-layouts.app title="Order {{ $order->order_number }} — VastraLoom">
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('account.orders') }}" class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-crimson mb-6">
            &larr; Back to Order History
        </a>

        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-linen">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Order Summary</p>
                    <h1 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mt-1">{{ $order->order_number }}</h1>
                    <p class="text-xs text-muted mt-1">Placed {{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-sand px-4 py-1.5 text-xs font-semibold capitalize">{{ $order->status }}</span>
                    <span class="rounded-full bg-peacock/10 text-peacock px-4 py-1.5 text-xs font-semibold uppercase">{{ $order->payment_method }} · {{ $order->payment_status }}</span>
                </div>
            </div>

            @php
                $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                $currentIndex = array_search($order->status, $steps, true);
            @endphp
            @if($order->status === 'cancelled')
                <div class="rounded-xl bg-crimson/10 border border-crimson/20 p-4 text-sm text-crimson font-medium">
                    This order has been cancelled.
                </div>
            @else
                <div>
                    <p class="text-xs uppercase tracking-wider text-muted font-semibold mb-3">Status Tracking</p>
                    <div class="grid grid-cols-5 gap-2 text-center text-xs">
                        @foreach($steps as $idx => $step)
                            @php $reached = $currentIndex !== false && $idx <= $currentIndex; @endphp
                            <div class="space-y-1.5">
                                <div class="h-1.5 rounded-full {{ $reached ? 'bg-peacock' : 'bg-linen' }}"></div>
                                <span class="block capitalize {{ $reached ? 'text-ink font-semibold' : 'text-muted' }}">{{ $step }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="rounded-xl bg-ivory/70 border border-linen p-4">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Shipping Destination</h2>
                    <p class="font-medium text-ink">{{ $order->shipping_name }}</p>
                    <p class="text-muted mt-1">{{ $order->shipping_address_line_1 }}</p>
                    @if($order->shipping_address_line_2)
                        <p class="text-muted">{{ $order->shipping_address_line_2 }}</p>
                    @endif
                    <p class="text-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                    <p class="text-muted">{{ $order->shipping_country }}</p>
                    <p class="text-muted mt-1">{{ $order->shipping_phone }} · {{ $order->shipping_email }}</p>
                </div>

                <div class="rounded-xl bg-ivory/70 border border-linen p-4 space-y-2">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Totals</h2>
                    <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>&#8377;{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Shipping</span><span>&#8377;{{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Tax</span><span>&#8377;{{ number_format((float) $order->tax_amount, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-linen font-semibold text-base">
                        <span>Total</span>
                        <span>&#8377;{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-editorial text-xl font-medium mb-4">Items Ordered</h2>
                <div class="divide-y divide-linen border border-linen rounded-xl overflow-hidden">
                    @foreach($order->items as $item)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                            <div>
                                <p class="font-medium text-ink">{{ $item->product_name }}</p>
                                <p class="text-xs text-muted">
                                    @if($item->variant_label) {{ $item->variant_label }} · @endif
                                    SKU: {{ $item->sku }} · Qty: {{ $item->quantity }} &times; &#8377;{{ number_format((float) $item->unit_price, 2) }}
                                </p>
                            </div>
                            <span class="font-semibold text-ink">&#8377;{{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
