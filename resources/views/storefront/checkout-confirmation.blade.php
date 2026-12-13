<x-layouts.app title="Order Confirmed {{ $order->order_number }} — VastraLoom">
    @php
        $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
        $currentIndex = array_search($order->status, $steps, true);
    @endphp

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="rounded-3xl border border-linen bg-white p-6 sm:p-10 space-y-8 shadow-xs">
            <div class="text-center space-y-2 pb-6 border-b border-linen">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-peacock/10 text-peacock text-xl font-semibold">
                    &#10003;
                </span>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Order Placed</p>
                <h1 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Thank You, {{ $order->shipping_name }}</h1>
                <p class="text-sm text-muted">
                    Order <strong class="text-ink">{{ $order->order_number }}</strong> is confirmed for <strong>Cash on Delivery</strong>.
                </p>
            </div>

            {{-- Status Tracking Bar --}}
            @if($order->status === 'cancelled')
                <div class="rounded-xl bg-crimson/10 border border-crimson/20 p-4 text-center text-sm text-crimson font-medium">
                    This order has been cancelled.
                </div>
            @else
                <div>
                    <p class="text-xs uppercase tracking-wider text-muted font-semibold mb-3">Order Progress</p>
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
                <div class="rounded-xl border border-linen bg-ivory/60 p-4 space-y-1">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Delivery Address</h2>
                    <p class="font-medium text-ink">{{ $order->shipping_name }}</p>
                    <p class="text-muted">{{ $order->shipping_address_line_1 }}</p>
                    @if($order->shipping_address_line_2)
                        <p class="text-muted">{{ $order->shipping_address_line_2 }}</p>
                    @endif
                    <p class="text-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                    <p class="text-muted">{{ $order->shipping_country }}</p>
                    <p class="text-muted pt-1">{{ $order->shipping_phone }} · {{ $order->shipping_email }}</p>
                </div>

                <div class="rounded-xl border border-linen bg-ivory/60 p-4 space-y-2">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Payment &amp; Totals</h2>
                    <div class="flex justify-between"><span class="text-muted">Payment Method</span><span class="font-medium uppercase">{{ $order->payment_method }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Payment Status</span><span class="capitalize font-medium">{{ $order->payment_status }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>&#8377;{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Shipping</span><span>&#8377;{{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-linen font-semibold text-base">
                        <span>Total Payable (COD)</span>
                        <span class="text-crimson">&#8377;{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-editorial text-xl font-medium mb-3">Order Items</h2>
                <div class="divide-y divide-linen border border-linen rounded-xl overflow-hidden">
                    @foreach($order->items as $item)
                        <div class="p-4 flex items-center justify-between gap-3 text-sm bg-white">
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

            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-linen">
                <a href="{{ route('account.orders') }}" class="rounded-full border border-linen px-5 py-2.5 text-sm font-medium hover:border-crimson transition">
                    View All Orders
                </a>
                <div class="flex gap-3">
                    <button type="button" onclick="window.print()" class="rounded-full border border-linen px-5 py-2.5 text-sm font-medium hover:border-ink transition">
                        Print Receipt
                    </button>
                    <a href="{{ route('shop.index') }}" class="rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
