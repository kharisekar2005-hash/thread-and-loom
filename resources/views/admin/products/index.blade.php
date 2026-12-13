<x-layouts.admin title="Products & Inventory — VastraLoom Admin">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Inventory &amp; Catalogue</p>
                <h1 class="font-editorial text-3xl font-medium text-ink">Textile Products</h1>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex rounded-full bg-crimson text-ivory px-5 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                + Add Textile Product
            </a>
        </div>

        {{-- Filters --}}
        <form action="{{ route('admin.products.index') }}" method="GET" class="rounded-2xl border border-linen bg-white p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, SKU, fabric..."
                   class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">

            <select name="category_id" class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="stock" class="rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm">
                <option value="">All Stock Levels</option>
                <option value="low" @selected(request('stock') === 'low')>Low Stock</option>
                <option value="out" @selected(request('stock') === 'out')>Out of Stock</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-full bg-ink text-ivory py-2 text-sm font-medium hover:bg-crimson transition">Filter</button>
                <a href="{{ route('admin.products.index') }}" class="rounded-full border border-linen px-4 py-2 text-sm text-muted hover:text-ink">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl border border-linen bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sand/60 text-xs uppercase text-muted border-b border-linen">
                        <tr>
                            <th class="py-3 px-4">Product</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">SKU</th>
                            <th class="py-3 px-4">Price</th>
                            <th class="py-3 px-4">Stock</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-linen/70">
                        @foreach($products as $product)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($product->primaryImageUrl())
                                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="w-10 h-12 rounded-lg object-cover bg-sand shrink-0">
                                        @endif
                                        <div>
                                            <p class="font-medium text-ink">{{ $product->name }}</p>
                                            <p class="text-xs text-muted">{{ $product->fabric_type }} · {{ $product->variants->count() }} colourway(s)</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-muted">{{ $product->category?->name }}</td>
                                <td class="py-3 px-4 text-xs font-mono">{{ $product->sku }}</td>
                                <td class="py-3 px-4 font-semibold">&#8377;{{ number_format((float) $product->price, 2) }}</td>
                                <td class="py-3 px-4">
                                    @php $stock = $product->totalStock(); @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $stock <= 0 ? 'bg-crimson/10 text-crimson' : ($stock <= $product->low_stock_threshold ? 'bg-terracotta/15 text-terracotta' : 'bg-peacock/10 text-peacock') }}">
                                        {{ $stock }} {{ $product->unit_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->is_active ? 'bg-peacock/10 text-peacock' : 'bg-sand text-muted' }}">
                                        {{ $product->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-medium text-ink hover:text-crimson">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-crimson hover:underline">Archive</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $products->links() }}
    </div>
</x-layouts.admin>
