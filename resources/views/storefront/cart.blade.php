<x-layouts.app title="Shopping Bag — VastraLoom">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-linen mb-8">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Your Selection</p>
                <h1 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Shopping Bag</h1>
            </div>
            @if($cart && $cart->items->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs uppercase tracking-wider text-crimson hover:underline">
                        Clear Shopping Bag
                    </button>
                </form>
            @endif
        </div>

        @if($cart && $cart->items->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Bag Items --}}
                <div class="lg:col-span-8 space-y-4">
                    @foreach($cart->items as $item)
                        @php
                            $product = $item->product;
                            $variant = $item->variant;
                            $availableStock = $variant ? $variant->stock_quantity : ($product?->stock_quantity ?? 0);
                            $sku = $variant ? $variant->sku : $product?->sku;
                            $liveUnitPrice = $variant ? (float) $variant->effectivePrice() : (float) ($product?->price ?? $item->unit_price);
                            $lineTotal = round($liveUnitPrice * $item->quantity, 2);
                        @endphp
                        <div class="rounded-2xl border border-linen bg-white p-4 sm:p-5 flex flex-col sm:flex-row gap-4 sm:items-center">
                            <a href="{{ $product ? route('products.show', $product) : '#' }}" class="w-24 h-28 rounded-xl bg-sand overflow-hidden shrink-0">
                                <x-product-media :src="$product?->primaryImageUrl()" :label="$product?->name ?? 'Product'" />
                            </a>

                            <div class="flex-1 min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] uppercase tracking-wider text-muted">
                                    <span>{{ $product?->fabric_type }}</span>
                                    @if($sku)
                                        <span>·</span>
                                        <span>SKU: {{ $sku }}</span>
                                    @endif
                                </div>

                                <h2 class="font-editorial text-lg font-medium text-ink">
                                    <a href="{{ $product ? route('products.show', $product) : '#' }}" class="hover:text-crimson transition">
                                        {{ $product?->name ?? 'Textile Item' }}
                                    </a>
                                </h2>

                                @if($variant)
                                    <div class="flex items-center gap-2 text-xs text-muted">
                                        <span class="w-3.5 h-3.5 rounded-full border border-black/15" style="background-color: {{ $variant->color_hex }}"></span>
                                        <span>{{ $variant->label() }}</span>
                                    </div>
                                @endif

                                <p class="text-xs text-peacock font-medium">
                                    {{ $availableStock > 0 ? "{$availableStock} in stock" : 'Out of stock' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-0 border-linen/70">
                                <div class="text-right">
                                    <p class="text-base font-semibold text-ink">&#8377;{{ number_format($lineTotal, 2) }}</p>
                                    <p class="text-xs text-muted">&#8377;{{ number_format($liveUnitPrice, 2) }} / {{ $product?->unit_type ?? 'unit' }}</p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <form action="{{ route('cart.items.update', $item) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <div data-qty-wrapper class="inline-flex items-center rounded-full border border-linen bg-ivory/40 px-1.5 h-9">
                                            <button type="button" data-qty-minus class="w-6 h-6 rounded-full hover:bg-sand text-sm font-medium" aria-label="Decrease">-</button>
                                            <input
                                                type="number"
                                                name="quantity"
                                                data-qty-input
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ max(1, $availableStock) }}"
                                                class="w-10 text-center text-xs font-semibold bg-transparent focus:outline-none"
                                            >
                                            <button type="button" data-qty-plus class="w-6 h-6 rounded-full hover:bg-sand text-sm font-medium" aria-label="Increase">+</button>
                                        </div>
                                        <button type="submit" class="rounded-full border border-linen px-3 py-1.5 text-xs font-medium hover:border-crimson hover:text-crimson transition">
                                            Update
                                        </button>
                                    </form>

                                    <form action="{{ route('cart.items.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-linen px-3 py-1.5 text-xs text-crimson hover:bg-crimson/10 transition" aria-label="Remove item">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Bag Summary --}}
                <div class="lg:col-span-4">
                    <div class="rounded-2xl border border-linen bg-white p-6 space-y-4 sticky top-24">
                        <h2 class="font-editorial text-xl font-medium text-ink">Order Summary</h2>

                        @if($summary['free_shipping_remaining'] > 0)
                            <div class="rounded-xl bg-sand/70 px-3.5 py-2.5 text-xs text-ink">
                                Add <strong>&#8377;{{ number_format($summary['free_shipping_remaining'], 0) }}</strong> more for complimentary shipping.
                            </div>
                        @else
                            <div class="rounded-xl bg-peacock/10 px-3.5 py-2.5 text-xs text-peacock font-medium">
                                Complimentary heritage shipping unlocked!
                            </div>
                        @endif

                        <dl class="space-y-2.5 text-sm pt-2">
                            <div class="flex justify-between">
                                <dt class="text-muted">Subtotal ({{ $cart->totalQuantity() }} {{ Str::plural('item', $cart->totalQuantity()) }})</dt>
                                <dd class="font-medium text-ink">&#8377;{{ number_format($summary['subtotal'], 2) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-muted">Shipping</dt>
                                <dd class="font-medium text-ink">
                                    {{ $summary['shipping_cost'] > 0 ? '₹'.number_format($summary['shipping_cost'], 2) : 'Free' }}
                                </dd>
                            </div>
                            <div class="flex justify-between pt-3 border-t border-linen text-base font-semibold text-ink">
                                <dt>Estimated Total</dt>
                                <dd>&#8377;{{ number_format($summary['total'], 2) }}</dd>
                            </div>
                        </dl>

                        <div class="pt-2 space-y-2.5">
                            @auth
                                <a href="{{ route('checkout.index') }}" class="block w-full text-center rounded-full bg-crimson py-3 text-sm font-medium text-ivory hover:bg-crimson-dark transition">
                                    Proceed to COD Checkout
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="block w-full text-center rounded-full bg-crimson py-3 text-sm font-medium text-ivory hover:bg-crimson-dark transition">
                                    Sign In to Checkout
                                </a>
                                <p class="text-[11px] text-center text-muted">
                                    Your shopping bag will be preserved when you sign in or <a href="{{ route('register') }}" class="text-crimson underline">register</a>.
                                </p>
                            @endauth

                            <a href="{{ route('shop.index') }}" class="block w-full text-center rounded-full border border-linen py-2.5 text-sm font-medium hover:border-crimson transition">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-linen bg-white p-12 text-center">
                <p class="font-editorial text-2xl text-ink mb-2">Your shopping bag is empty</p>
                <p class="text-sm text-muted mb-6">Explore our handwoven sarees, cotton yardage, and dress materials.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex rounded-full bg-crimson text-ivory px-6 py-3 text-sm font-medium hover:bg-crimson-dark transition">
                    Browse Textiles
                </a>
            </div>
        @endif
    </section>
</x-layouts.app>
