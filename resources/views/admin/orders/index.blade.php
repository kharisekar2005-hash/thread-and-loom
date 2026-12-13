<x-layouts.admin title="Orders — VastraLoom Admin">
    <div class="space-y-6">
        <div>
            <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Fulfilment &amp; COD</p>
            <h1 class="font-editorial text-3xl font-medium text-ink">Customer Orders</h1>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="rounded-2xl border border-linen bg-white p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Order #, customer name, phone..."
                   class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">

            <select name="status" class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">
                <option value="">All Order Statuses</option>
                @foreach(\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>

            <select name="payment_status" class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">
                <option value="">All Payment Statuses</option>
                @foreach(\App\Models\Order::PAYMENT_STATUSES as $pStatus)
                    <option value="{{ $pStatus }}" @selected(request('payment_status') === $pStatus)>{{ ucfirst($pStatus) }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-full bg-ink text-ivory py-2 text-sm font-medium hover:bg-crimson transition">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-linen px-4 py-2 text-sm text-muted hover:text-ink">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl border border-linen bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sand/60 text-xs uppercase text-muted border-b border-linen">
                        <tr>
                            <th class="py-3 px-4">Order #</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Placed</th>
                            <th class="py-3 px-4">Items</th>
                            <th class="py-3 px-4">Order Status</th>
                            <th class="py-3 px-4">COD Payment</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-linen/70">
                        @forelse($orders as $order)
                            <tr>
                                <td class="py-3 px-4 font-semibold text-ink">{{ $order->order_number }}</td>
                                <td class="py-3 px-4">
                                    <p class="font-medium text-ink">{{ $order->shipping_name }}</p>
                                    <p class="text-xs text-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }}</p>
                                </td>
                                <td class="py-3 px-4 text-xs text-muted">{{ ($order->placed_at ?? $order->created_at)->format('d M Y, H:i') }}</td>
                                <td class="py-3 px-4">{{ $order->items->sum('quantity') }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full bg-sand px-2.5 py-0.5 text-xs font-medium capitalize">{{ $order->status }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full bg-peacock/10 text-peacock px-2.5 py-0.5 text-xs font-medium capitalize">{{ $order->payment_status }}</span>
                                </td>
                                <td class="py-3 px-4 text-right font-semibold">&#8377;{{ number_format((float) $order->total, 2) }}</td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-medium text-crimson hover:underline">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-muted">No orders match the current filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $orders->links() }}
    </div>
</x-layouts.admin>
