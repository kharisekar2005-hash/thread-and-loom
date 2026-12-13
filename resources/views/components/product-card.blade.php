@props(['product'])

@php
    $primaryUrl = $product->primaryImageUrl();
    $stock = $product->totalStock();
    $discountPercent = ($product->compare_at_price && (float) $product->compare_at_price > (float) $product->price)
        ? (int) round((1 - ((float) $product->price / (float) $product->compare_at_price)) * 100)
        : null;
@endphp

<article class="group flex flex-col rounded-2xl border border-linen bg-white overflow-hidden shadow-xs hover:shadow-md transition duration-300">
    <a href="{{ route('products.show', $product) }}" class="relative aspect-[4/5] bg-sand overflow-hidden">
        <x-product-media :src="$primaryUrl" :label="$product->name" class="group-hover:scale-105 transition duration-500" />

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if($discountPercent)
                <span class="rounded-full bg-crimson px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-ivory">
                    {{ $discountPercent }}% OFF
                </span>
            @endif
            @if($product->is_featured)
                <span class="rounded-full bg-ink/85 px-2.5 py-0.5 text-[11px] font-medium tracking-wide text-ivory">
                    Featured
                </span>
            @endif
        </div>

        @if($stock <= 0)
            <span class="absolute bottom-3 left-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-crimson border border-crimson/20">
                Sold Out
            </span>
        @endif
    </a>

    <div class="flex-1 flex flex-col p-4 sm:p-5">
        <div class="flex items-center justify-between gap-2 text-[11px] uppercase tracking-[0.14em] text-muted mb-1.5">
            <span class="truncate">{{ $product->category?->name }}</span>
            <span class="shrink-0">{{ $product->fabric_type }}</span>
        </div>

        <h3 class="font-editorial text-base sm:text-lg font-medium text-ink leading-snug mb-1.5 group-hover:text-crimson transition">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        @if($product->short_description)
            <p class="text-xs text-muted line-clamp-2 mb-3">{{ $product->short_description }}</p>
        @endif

        {{-- Color Swatches Preview --}}
        @if($product->activeVariants->isNotEmpty())
            <div class="flex items-center gap-1.5 mb-3">
                @foreach($product->activeVariants->take(4) as $variant)
                    <span
                        title="{{ $variant->color_name }}"
                        class="w-4 h-4 rounded-full border border-black/15"
                        style="background-color: {{ $variant->color_hex }}"
                    ></span>
                @endforeach
                @if($product->activeVariants->count() > 4)
                    <span class="text-[11px] text-muted">+{{ $product->activeVariants->count() - 4 }}</span>
                @endif
            </div>
        @endif

        <div class="mt-auto pt-3 border-t border-linen/70 flex items-end justify-between gap-2">
            <div>
                <div class="flex items-baseline gap-2">
                    <span class="text-base sm:text-lg font-semibold text-ink">
                        &#8377;{{ number_format((float) $product->price, 0) }}
                    </span>
                    @if($product->compare_at_price && (float) $product->compare_at_price > (float) $product->price)
                        <span class="text-xs text-muted line-through">
                            &#8377;{{ number_format((float) $product->compare_at_price, 0) }}
                        </span>
                    @endif
                </div>
                <span class="text-[11px] text-muted">per {{ $product->unit_type }}</span>
            </div>

            <a href="{{ route('products.show', $product) }}"
               class="inline-flex items-center rounded-full border border-linen px-3.5 py-1.5 text-xs font-medium text-ink hover:border-crimson hover:bg-crimson hover:text-ivory transition">
                View
            </a>
        </div>
    </div>
</article>
