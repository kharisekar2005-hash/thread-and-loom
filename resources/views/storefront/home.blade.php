<x-layouts.app title="VastraLoom — Heritage Indian Textiles & Handloom Fabrics">
    {{-- Editorial Hero Section --}}
    <section class="relative overflow-hidden border-b border-linen bg-gradient-to-br from-ivory via-sand/70 to-ivory">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-zari/40 bg-white/80 px-4 py-1.5 text-xs uppercase tracking-[0.2em] text-terracotta font-semibold">
                    Heritage Indian Looms · Autumn–Festive Collection
                </span>

                <h1 class="font-editorial text-4xl sm:text-5xl lg:text-6xl font-medium tracking-tight text-ink leading-[1.1]">
                    Timeless Weaves, Woven for Modern Wardrobes.
                </h1>

                <p class="text-base sm:text-lg text-muted max-w-2xl leading-relaxed">
                    Discover pure Kanjeevaram mulberry silks, Bagru handblock mulmul yardage, Maheshwari unstitched ensembles, and artisan home textiles sourced directly from weaver clusters across India.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-full bg-crimson px-7 py-3.5 text-sm font-medium text-ivory hover:bg-crimson-dark transition shadow-sm">
                        Explore All Textiles
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('shop.index', ['category' => 'sarees']) }}" class="inline-flex items-center rounded-full border border-ink/20 bg-white/90 px-7 py-3.5 text-sm font-medium text-ink hover:border-crimson hover:text-crimson transition">
                        Shop Heritage Sarees
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-linen max-w-lg text-xs sm:text-sm">
                    <div>
                        <p class="font-editorial text-xl sm:text-2xl font-semibold text-ink">{{ $categories->count() }}</p>
                        <p class="text-muted">Curated Categories</p>
                    </div>
                    <div>
                        <p class="font-editorial text-xl sm:text-2xl font-semibold text-ink">100%</p>
                        <p class="text-muted">Verified GSM &amp; Weave</p>
                    </div>
                    <div>
                        <p class="font-editorial text-xl sm:text-2xl font-semibold text-ink">COD</p>
                        <p class="text-muted">Cash on Delivery</p>
                    </div>
                </div>
            </div>

            {{-- Hero Featured Loom Card --}}
            @if($heroProduct)
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl border border-linen bg-white p-4 sm:p-5 shadow-md">
                        <a href="{{ route('products.show', $heroProduct) }}" class="block aspect-[4/5] rounded-2xl overflow-hidden bg-sand">
                            <x-product-media :src="$heroProduct->primaryImageUrl()" :label="$heroProduct->name" class="hover:scale-105 transition duration-500" />
                        </a>
                        <div class="mt-4 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.18em] text-zari font-semibold">Loom Spotlight</p>
                                <a href="{{ route('products.show', $heroProduct) }}" class="font-editorial text-lg font-medium text-ink hover:text-crimson transition">
                                    {{ $heroProduct->name }}
                                </a>
                                <p class="text-xs text-muted">{{ $heroProduct->fabric_type }} · {{ $heroProduct->weave_pattern }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-lg font-semibold text-crimson">&#8377;{{ number_format((float) $heroProduct->price, 0) }}</p>
                                <a href="{{ route('products.show', $heroProduct) }}" class="text-xs underline underline-offset-4 text-ink hover:text-crimson">View Loom</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Category Collections --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Curated Looms</p>
                <h2 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Shop by Category</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium text-crimson hover:underline underline-offset-4">
                View Full Catalogue &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
            @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                   class="group rounded-2xl border border-linen bg-white p-3.5 hover:border-crimson hover:shadow-md transition flex flex-col">
                    <div class="aspect-square rounded-xl overflow-hidden bg-sand mb-3">
                        @if($category->imageUrl())
                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        @endif
                    </div>
                    <h3 class="font-editorial text-base font-medium text-ink group-hover:text-crimson transition">{{ $category->name }}</h3>
                    <p class="text-xs text-muted mt-0.5">{{ $category->products_count }} {{ Str::plural('textile', $category->products_count) }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Products --}}
    <section class="bg-sand/55 border-y border-linen py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Editor's Selection</p>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Featured Textiles</h2>
                </div>
                <a href="{{ route('shop.index', ['sort' => 'featured']) }}" class="text-sm font-medium text-crimson hover:underline underline-offset-4">
                    Browse Featured &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Best Sellers --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Patron Favourites</p>
                <h2 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Best Sellers</h2>
            </div>
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="text-sm font-medium text-crimson hover:underline underline-offset-4">
                Shop New Arrivals &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Heritage Craft & Delivery Promise --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
        <div class="rounded-3xl border border-linen bg-ink text-ivory p-8 sm:p-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-2">01 · Loom Provenance</p>
                <h3 class="font-editorial text-xl text-white mb-2">Authentic Cluster Sourcing</h3>
                <p class="text-sm text-ivory/75 leading-relaxed">Every weave lists verified fabric composition, GSM weight, loom pattern, and care guidance.</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-2">02 · Custom Yardage</p>
                <h3 class="font-editorial text-xl text-white mb-2">By the Meter or Drape</h3>
                <p class="text-sm text-ivory/75 leading-relaxed">Order continuous cotton and linen cuts per meter or complete unstitched dress material sets.</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-2">03 · Cash on Delivery</p>
                <h3 class="font-editorial text-xl text-white mb-2">Pay When It Arrives</h3>
                <p class="text-sm text-ivory/75 leading-relaxed">Simple, dependable Cash on Delivery across India with transparent order tracking in your account.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
