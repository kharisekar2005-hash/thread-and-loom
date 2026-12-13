<x-layouts.admin :title="'Order ' . $order->order_number . ' — VastraLoom Admin'">
    <div class="max-w-5xl space-y-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex text-sm text-muted hover:text-crimson">&larr; Back to Orders</a>

        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-linen">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Order Record</p>
                    <h1 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mt-1">{{ $order->order_number }}</h1>
                    <p class="text-xs text-muted mt-1">Placed {{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}</p>
                </div>

                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex flex-wrap items-center gap-2.5">
                    @csrf
                    @method('PATCH')

                    <select name="status" aria-label="Order status" class="rounded-full border border-linen bg-ivory/60 px-4 py-2 text-sm capitalize">
                        @foreach(\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>

                    <select name="payment_status" aria-label="Payment status" class="rounded-full border border-linen bg-ivory/60 px-4 py-2 text-sm capitalize">
                        @foreach(\App\Models\Order::PAYMENT_STATUSES as $pStatus)
                            <option value="{{ $pStatus }}" @selected($order->payment_status === $pStatus)>Payment: {{ ucfirst($pStatus) }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="rounded-full bg-crimson text-ivory px-5 py-2 text-sm font-medium hover:bg-crimson-dark transition">
                        Update Order
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="rounded-xl border border-linen bg-ivory/50 p-4 space-y-1">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Customer &amp; Shipping</h2>
                    <p class="font-medium text-ink">{{ $order->shipping_name }}</p>
                    <p class="text-muted">{{ $order->shipping_email }} · {{ $order->shipping_phone }}</p>
                    <p class="text-muted pt-1">{{ $order->shipping_address_line_1 }}</p>
                    @if($order->shipping_address_line_2)
                        <p class="text-muted">{{ $order->shipping_address_line_2 }}</p>
                    @endif
                    <p class="text-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                    <p class="text-muted">{{ $order->shipping_country }}</p>
                    @if($order->notes)
                        <p class="pt-2 text-xs text-ink"><strong>Notes:</strong> {{ $order->notes }}</p>
                    @endif
                </div>

                <div class="rounded-xl border border-linen bg-ivory/50 p-4 space-y-2">
                    <h2 class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Payment &amp; Totals</h2>
                    <div class="flex justify-between"><span class="text-muted">Method</span><span class="uppercase font-medium">{{ $order->payment_method }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>&#8377;{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Shipping</span><span>&#8377;{{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-linen font-semibold text-base">
                        <span>Total</span>
                        <span class="text-crimson">&#8377;{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-editorial text-xl font-medium mb-3">Line Item Snapshots</h2>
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
        </div>
    </div>
</x-layouts.admin>
