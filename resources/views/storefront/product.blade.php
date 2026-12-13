<x-layouts.app :title="$product->name . ' — VastraLoom'">
    @php
        $initialPrice = $selectedVariant ? $selectedVariant->effectivePrice() : $product->price;
        $initialStock = $selectedVariant ? $selectedVariant->stock_quantity : $product->stock_quantity;
        $initialSku = $selectedVariant ? $selectedVariant->sku : $product->sku;
        $primaryImg = $selectedVariant?->images->first()?->url() ?? $product->primaryImageUrl();
        $galleryImages = $product->images->filter(function ($image) {
            $path = parse_url($image->url(), PHP_URL_PATH) ?: $image->url();

            return ! str_ends_with(strtolower($path), '.svg');
        });
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" data-product-detail>
        {{-- Breadcrumbs --}}
        <nav class="flex flex-wrap items-center gap-2 text-xs text-muted mb-8">
            <a href="{{ route('home') }}" class="hover:text-crimson">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-crimson">Shop</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-crimson">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-ink font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
            {{-- Gallery --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="aspect-[4/5] rounded-3xl border border-linen bg-sand overflow-hidden">
                    <x-product-media :src="$primaryImg" :label="$selectedVariant?->label() ?? $product->name" />
                </div>

                @if($galleryImages->count() > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        @foreach($galleryImages as $img)
                            @php $imgUrl = $img->url(); @endphp
                            <button
                                type="button"
                                data-gallery-thumb
                                data-image-src="{{ $imgUrl }}"
                                data-image-alt="{{ $img->alt_text ?? $product->name }}"
                                class="aspect-square rounded-xl overflow-hidden border bg-sand transition {{ $imgUrl === $primaryImg ? 'ring-2 ring-crimson' : 'border-linen hover:border-crimson' }}"
                            >
                                <img src="{{ $imgUrl }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details & Variant Purchase Panel --}}
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.18em] text-zari font-semibold mb-2">
                        <span>{{ $product->category?->name }}</span>
                        <span>·</span>
                        <span>{{ $product->fabric_type }}</span>
                    </div>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-medium text-ink leading-tight">{{ $product->name }}</h1>
                    <p class="mt-2 text-xs text-muted">SKU: <span data-variant-sku class="font-medium text-ink">{{ $initialSku }}</span></p>
                </div>

                <div class="flex flex-wrap items-baseline gap-3 pb-5 border-b border-linen">
                    <span class="text-3xl font-semibold text-ink">
                        &#8377;<span data-variant-price>{{ number_format((float) $initialPrice, 2) }}</span>
                    </span>
                    @if($product->compare_at_price && (float) $product->compare_at_price > (float) $initialPrice)
                        <span class="text-base text-muted line-through">&#8377;{{ number_format((float) $product->compare_at_price, 2) }}</span>
                    @endif
                    <span class="text-sm text-muted">/ {{ $product->unit_type }}</span>

                    <div class="ml-auto">
                        <span data-variant-stock class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {{ $initialStock > 0 ? 'bg-peacock/10 text-peacock' : 'bg-crimson/10 text-crimson' }}">
                            {{ $initialStock > 0 ? "In Stock ({$initialStock} available)" : 'Out of Stock' }}
                        </span>
                    </div>
                </div>

                <p class="text-sm sm:text-base text-muted leading-relaxed">{{ $product->description }}</p>

                {{-- Colour Variants --}}
                @if($product->activeVariants->isNotEmpty())
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink">Colourway:</span>
                            <span data-variant-label class="text-muted font-medium">{{ $selectedVariant?->label() }}</span>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            @foreach($product->activeVariants as $variant)
                                @php
                                    $variantImg = $variant->images->first()?->url() ?? $primaryImg;
                                    $isSelected = $selectedVariant && $selectedVariant->id === $variant->id;
                                @endphp
                                <button
                                    type="button"
                                    data-variant-swatch
                                    data-variant-id="{{ $variant->id }}"
                                    data-variant-label="{{ $variant->label() }}"
                                    data-variant-sku="{{ $variant->sku }}"
                                    data-variant-price="{{ number_format((float) $variant->effectivePrice(), 2) }}"
                                    data-variant-stock="{{ $variant->stock_quantity }}"
                                    data-variant-image="{{ $variantImg }}"
                                    class="flex items-center gap-2 rounded-full border border-linen bg-white px-3.5 py-2 text-xs font-medium transition {{ $isSelected ? 'ring-2 ring-crimson ring-offset-2' : 'hover:border-ink' }}"
                                >
                                    <span class="w-4 h-4 rounded-full border border-black/20" style="background-color: {{ $variant->color_hex }}"></span>
                                    <span>{{ $variant->color_name }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Add to Bag & Wishlist --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <form action="{{ route('cart.store') }}" method="POST" class="flex-1 flex flex-col sm:flex-row gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="product_variant_id" data-variant-input value="{{ $selectedVariant?->id }}">

                        <div data-qty-wrapper class="inline-flex items-center rounded-full border border-linen bg-white px-2 h-12 w-fit">
                            <button type="button" data-qty-minus class="w-8 h-8 rounded-full hover:bg-sand text-lg font-medium" aria-label="Decrease quantity">-</button>
                            <input
                                type="number"
                                name="quantity"
                                data-qty-input
                                value="1"
                                min="1"
                                max="{{ max(1, $initialStock) }}"
                                class="w-12 text-center text-sm font-semibold bg-transparent focus:outline-none"
                            >
                            <button type="button" data-qty-plus class="w-8 h-8 rounded-full hover:bg-sand text-lg font-medium" aria-label="Increase quantity">+</button>
                        </div>

                        <button
                            type="submit"
                            data-add-to-bag
                            @disabled($initialStock <= 0)
                            class="flex-1 h-12 rounded-full bg-crimson px-6 text-sm font-medium text-ivory hover:bg-crimson-dark disabled:opacity-50 disabled:cursor-not-allowed transition"
                        >
                            {{ $initialStock > 0 ? 'Add to Shopping Bag' : 'Currently Out of Stock' }}
                        </button>
                    </form>

                    @auth
                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="h-12 px-5 rounded-full border border-linen bg-white text-sm font-medium hover:border-crimson transition w-full sm:w-auto">
                                {{ $isWishlisted ? 'Saved ♥' : 'Save ♡' }}
                            </button>
                        </form>
                    @endauth
                </div>

                {{-- Textile Specifications --}}
                <div class="rounded-2xl border border-linen bg-white p-5 space-y-3">
                    <h2 class="text-xs uppercase tracking-[0.2em] text-muted font-semibold">Textile Specifications</h2>
                    <dl class="grid grid-cols-2 gap-y-3 gap-x-4 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Fabric</dt>
                            <dd class="font-medium text-ink">{{ $product->fabric_type }}</dd>
                        </div>
                        @if($product->weave_pattern)
                            <div>
                                <dt class="text-xs text-muted">Weave / Craft</dt>
                                <dd class="font-medium text-ink">{{ $product->weave_pattern }}</dd>
                            </div>
                        @endif
                        @if($product->gsm)
                            <div>
                                <dt class="text-xs text-muted">Weight</dt>
                                <dd class="font-medium text-ink">{{ $product->gsm }} GSM</dd>
                            </div>
                        @endif
                        @if($product->width_cm)
                            <div>
                                <dt class="text-xs text-muted">Width</dt>
                                <dd class="font-medium text-ink">{{ $product->width_cm }} cm</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-muted">Selling Unit</dt>
                            <dd class="font-medium text-ink capitalize">Per {{ $product->unit_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Payment</dt>
                            <dd class="font-medium text-peacock">Cash on Delivery Eligible</dd>
                        </div>
                    </dl>
                    @if($product->care_instructions)
                        <div class="pt-3 border-t border-linen/70 text-xs text-muted">
                            <strong class="text-ink">Care:</strong> {{ $product->care_instructions }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <div class="mt-16 pt-12 border-t border-linen">
                <h2 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mb-6">From the Same Loom Collection</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layouts.app>
