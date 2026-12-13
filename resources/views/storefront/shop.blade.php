<x-layouts.app :title="($activeCategory ? $activeCategory->name : 'All Textiles') . ' — VastraLoom'">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-linen">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Textile Catalogue</p>
                <h1 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">
                    {{ $activeCategory ? $activeCategory->name : 'All Heritage Textiles' }}
                </h1>
                @if($activeCategory?->description)
                    <p class="text-sm text-muted mt-2 max-w-2xl">{{ $activeCategory->description }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button" data-filter-drawer-toggle class="lg:hidden inline-flex items-center gap-2 rounded-full border border-linen bg-white px-4 py-2 text-sm font-medium">
                    Filters
                </button>

                <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">
                    @if($filters['q']) <input type="hidden" name="q" value="{{ $filters['q'] }}"> @endif
                    @if($filters['category']) <input type="hidden" name="category" value="{{ $filters['category'] }}"> @endif
                    @if($filters['fabric']) <input type="hidden" name="fabric" value="{{ $filters['fabric'] }}"> @endif
                    @if($filters['min_price'] !== '') <input type="hidden" name="min_price" value="{{ $filters['min_price'] }}"> @endif
                    @if($filters['max_price'] !== '') <input type="hidden" name="max_price" value="{{ $filters['max_price'] }}"> @endif
                    @if($filters['in_stock']) <input type="hidden" name="in_stock" value="1"> @endif

                    <label for="sort" class="text-xs uppercase tracking-wider text-muted">Sort</label>
                    <select id="sort" name="sort" onchange="this.form.submit()" class="rounded-full border border-linen bg-white px-4 py-2 text-sm focus:outline-none focus:border-crimson">
                        <option value="featured" @selected($filters['sort'] === 'featured')>Featured</option>
                        <option value="newest" @selected($filters['sort'] === 'newest')>Newest</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Filter Sidebar (Desktop + Mobile Toggle) --}}
            <aside data-filter-drawer class="hidden lg:block lg:col-span-3 space-y-6">
                <form action="{{ route('shop.index') }}" method="GET" class="rounded-2xl border border-linen bg-white p-5 space-y-6">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                    <div>
                        <label for="filter_q" class="block text-xs uppercase tracking-wider text-muted font-semibold mb-2">Keyword / SKU</label>
                        <input
                            id="filter_q"
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            placeholder="Search weave, silk, SKU..."
                            class="w-full rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm focus:outline-none focus:border-crimson"
                        >
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Category</p>
                        <div class="space-y-1.5 text-sm">
                            <label class="flex items-center justify-between cursor-pointer py-1">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="" @checked($filters['category'] === '') class="text-crimson focus:ring-crimson">
                                    <span>All Categories</span>
                                </span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center justify-between cursor-pointer py-1">
                                    <span class="flex items-center gap-2">
                                        <input type="radio" name="category" value="{{ $category->slug }}" @checked($filters['category'] === $category->slug) class="text-crimson focus:ring-crimson">
                                        <span>{{ $category->name }}</span>
                                    </span>
                                    <span class="text-xs text-muted">{{ $category->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="filter_fabric" class="block text-xs uppercase tracking-wider text-muted font-semibold mb-2">Fabric Composition</label>
                        <select id="filter_fabric" name="fabric" class="w-full rounded-xl border border-linen bg-ivory/40 px-3.5 py-2 text-sm focus:outline-none focus:border-crimson">
                            <option value="">All Fabrics</option>
                            @foreach($fabricTypes as $fabricType)
                                <option value="{{ $fabricType }}" @selected($filters['fabric'] === $fabricType)>{{ $fabricType }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-muted font-semibold mb-2">Price Range (&#8377;)</p>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" min="0" placeholder="Min" value="{{ $filters['min_price'] }}" class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2 text-sm">
                            <input type="number" name="max_price" min="0" placeholder="Max" value="{{ $filters['max_price'] }}" class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2 text-sm">
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock']) class="rounded border-linen text-crimson focus:ring-crimson">
                        <span>In Stock Only</span>
                    </label>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 rounded-full bg-crimson text-ivory py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                            Apply
                        </button>
                        <a href="{{ route('shop.index') }}" class="rounded-full border border-linen px-4 py-2.5 text-sm text-muted hover:text-ink transition">
                            Reset
                        </a>
                    </div>
                </form>
            </aside>

            {{-- Product Grid --}}
            <div class="lg:col-span-9">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5 text-sm text-muted">
                    <p>Showing <strong class="text-ink">{{ $products->total() }}</strong> {{ Str::plural('textile', $products->total()) }}</p>
                    @if($filters['q'])
                        <p>Search results for <strong class="text-ink">"{{ $filters['q'] }}"</strong></p>
                    @endif
                </div>

                @if($products->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-linen bg-white p-12 text-center">
                        <p class="font-editorial text-2xl text-ink mb-2">No textiles match these filters</p>
                        <p class="text-sm text-muted mb-6">Try clearing your search keyword or adjusting the fabric and price filters.</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                            Reset All Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
