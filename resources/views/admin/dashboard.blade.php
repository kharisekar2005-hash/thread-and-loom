<x-layouts.admin title="Dashboard — VastraLoom Admin">
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Operations Overview</p>
                <h1 class="font-editorial text-3xl font-medium text-ink mt-1">VastraLoom Store Dashboard</h1>
            </div>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('admin.products.create') }}" class="rounded-full bg-crimson text-ivory px-5 py-2 font-medium hover:bg-crimson-dark transition">+ Add Textile</a>
                <a href="{{ route('admin.categories.create') }}" class="rounded-full border border-linen bg-white px-5 py-2 font-medium hover:border-crimson transition">+ Add Category</a>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="rounded-2xl border border-linen bg-white p-5 col-span-2 lg:col-span-2">
                <p class="text-xs uppercase tracking-wider text-muted">Total Revenue</p>
                <p class="font-editorial text-3xl font-semibold text-crimson mt-2">&#8377;{{ number_format($stats['revenue'], 2) }}</p>
            </div>
            <div class="rounded-2xl border border-linen bg-white p-5">
                <p class="text-xs uppercase tracking-wider text-muted">Total Orders</p>
                <p class="font-editorial text-3xl font-semibold text-ink mt-2">{{ $stats['orders'] }}</p>
            </div>
            <div class="rounded-2xl border border-linen bg-white p-5">
                <p class="text-xs uppercase tracking-wider text-muted">Pending COD</p>
                <p class="font-editorial text-3xl font-semibold text-terracotta mt-2">{{ $stats['pending_orders'] }}</p>
            </div>
            <div class="rounded-2xl border border-linen bg-white p-5">
                <p class="text-xs uppercase tracking-wider text-muted">Products</p>
                <p class="font-editorial text-3xl font-semibold text-ink mt-2">{{ $stats['products'] }}</p>
            </div>
            <div class="rounded-2xl border border-linen bg-white p-5">
                <p class="text-xs uppercase tracking-wider text-muted">Customers</p>
                <p class="font-editorial text-3xl font-semibold text-ink mt-2">{{ $stats['customers'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Recent Orders --}}
            <div class="lg:col-span-8 rounded-2xl border border-linen bg-white p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-editorial text-xl font-medium">Recent Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs text-crimson font-medium hover:underline">Manage All Orders &rarr;</a>
                </div>
                @if($recentOrders->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs uppercase text-muted border-b border-linen">
                                <tr>
                                    <th class="py-2.5 pr-4">Order</th>
                                    <th class="py-2.5 pr-4">Customer</th>
                                    <th class="py-2.5 pr-4">Status</th>
                                    <th class="py-2.5 pr-4 text-right">Total</th>
                                    <th class="py-2.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-linen/70">
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td class="py-3 pr-4 font-medium">{{ $order->order_number }}</td>
                                        <td class="py-3 pr-4 text-muted">{{ $order->shipping_name }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="rounded-full bg-sand px-2.5 py-0.5 text-xs capitalize font-medium">{{ $order->status }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-right font-semibold">&#8377;{{ number_format((float) $order->total, 2) }}</td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-crimson hover:underline">Manage</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-muted py-4">No orders have been placed yet.</p>
                @endif
            </div>

            {{-- Low Stock Alerts --}}
            <div class="lg:col-span-4 rounded-2xl border border-linen bg-white p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-editorial text-xl font-medium">Low Stock Alerts</h2>
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="text-xs text-crimson hover:underline">View All</a>
                </div>

                @if($lowStockVariants->isNotEmpty() || $lowStockProducts->isNotEmpty())
                    <div class="space-y-3 text-sm">
                        @foreach($lowStockVariants as $variant)
                            <a href="{{ route('admin.products.edit', $variant->product) }}" class="flex items-center justify-between p-3 rounded-xl bg-ivory border border-linen hover:border-crimson transition">
                                <div class="min-w-0 pr-2">
                                    <p class="font-medium text-ink truncate">{{ $variant->product->name }}</p>
                                    <p class="text-xs text-muted">{{ $variant->color_name }} · {{ $variant->sku }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-crimson/10 text-crimson px-2.5 py-0.5 text-xs font-semibold">{{ $variant->stock_quantity }} left</span>
                            </a>
                        @endforeach

                        @foreach($lowStockProducts as $lowProd)
                            <a href="{{ route('admin.products.edit', $lowProd) }}" class="flex items-center justify-between p-3 rounded-xl bg-ivory border border-linen hover:border-crimson transition">
                                <div class="min-w-0 pr-2">
                                    <p class="font-medium text-ink truncate">{{ $lowProd->name }}</p>
                                    <p class="text-xs text-muted">{{ $lowProd->sku }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-crimson/10 text-crimson px-2.5 py-0.5 text-xs font-semibold">{{ $lowProd->stock_quantity }} left</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-peacock">All active textiles and colourways are well stocked.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
