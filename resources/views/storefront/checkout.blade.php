<x-layouts.app title="Checkout (Cash on Delivery) — VastraLoom">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="pb-6 border-b border-linen mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Secure Checkout</p>
                <h1 class="font-editorial text-3xl sm:text-4xl font-medium text-ink">Shipping &amp; Cash on Delivery</h1>
            </div>
            <a href="{{ route('cart.index') }}" class="text-sm text-muted hover:text-crimson">&larr; Back to Shopping Bag</a>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

            <div class="lg:col-span-7 space-y-6">
                {{-- Saved Addresses Selector --}}
                @if($addresses->isNotEmpty())
                    <div class="rounded-2xl border border-linen bg-white p-6">
                        <h2 class="font-editorial text-xl font-medium mb-4">Choose a Saved Address</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($addresses as $address)
                                <label class="rounded-xl border border-linen p-3.5 cursor-pointer hover:border-crimson transition flex items-start gap-2.5">
                                    <input
                                        type="radio"
                                        name="address_id"
                                        value="{{ $address->id }}"
                                        data-saved-address
                                        data-name="{{ $address->full_name }}"
                                        data-phone="{{ $address->phone }}"
                                        data-line1="{{ $address->address_line_1 }}"
                                        data-line2="{{ $address->address_line_2 }}"
                                        data-city="{{ $address->city }}"
                                        data-state="{{ $address->state }}"
                                        data-postal="{{ $address->postal_code }}"
                                        data-country="{{ $address->country }}"
                                        @checked(old('address_id', $defaultAddress?->id) == $address->id)
                                        class="mt-1 text-crimson focus:ring-crimson"
                                    >
                                    <div class="text-xs">
                                        <p class="font-semibold text-ink uppercase tracking-wider">{{ $address->label }}</p>
                                        <p class="font-medium text-ink mt-0.5">{{ $address->full_name }}</p>
                                        <p class="text-muted mt-0.5">{{ $address->formatted() }}</p>
                                    </div>
                                </label>
                            @endforeach

                            <label class="rounded-xl border border-dashed border-linen p-3.5 cursor-pointer hover:border-crimson transition flex items-center gap-2.5 text-xs font-medium text-muted">
                                <input
                                    type="radio"
                                    name="address_id"
                                    value=""
                                    data-saved-address
                                    data-clear="1"
                                    @checked(old('address_id') === '')
                                    class="text-crimson focus:ring-crimson"
                                >
                                <span>Enter a different shipping address</span>
                            </label>
                        </div>
                    </div>
                @endif

                {{-- Shipping Fields --}}
                <div class="rounded-2xl border border-linen bg-white p-6 space-y-4">
                    <h2 class="font-editorial text-xl font-medium">Delivery Details</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_name" class="block text-sm font-medium mb-1">Recipient Name *</label>
                            <input id="shipping_name" name="shipping_name" type="text" required
                                   value="{{ old('shipping_name', $defaultAddress?->full_name ?? $user->name) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="shipping_email" class="block text-sm font-medium mb-1">Email for Receipt *</label>
                            <input id="shipping_email" name="shipping_email" type="email" required
                                   value="{{ old('shipping_email', $user->email) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="shipping_phone" class="block text-sm font-medium mb-1">Phone Number *</label>
                            <input id="shipping_phone" name="shipping_phone" type="text" required
                                   value="{{ old('shipping_phone', $defaultAddress?->phone ?? $user->phone) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="shipping_postal_code" class="block text-sm font-medium mb-1">PIN / Postal Code *</label>
                            <input id="shipping_postal_code" name="shipping_postal_code" type="text" required
                                   value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address_line_1" class="block text-sm font-medium mb-1">Street Address *</label>
                            <input id="shipping_address_line_1" name="shipping_address_line_1" type="text" required
                                   value="{{ old('shipping_address_line_1', $defaultAddress?->address_line_1) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address_line_2" class="block text-sm font-medium mb-1">Apartment, Floor, Landmark</label>
                            <input id="shipping_address_line_2" name="shipping_address_line_2" type="text"
                                   value="{{ old('shipping_address_line_2', $defaultAddress?->address_line_2) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="shipping_city" class="block text-sm font-medium mb-1">City *</label>
                            <input id="shipping_city" name="shipping_city" type="text" required
                                   value="{{ old('shipping_city', $defaultAddress?->city) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="shipping_state" class="block text-sm font-medium mb-1">State *</label>
                            <input id="shipping_state" name="shipping_state" type="text" required
                                   value="{{ old('shipping_state', $defaultAddress?->state) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_country" class="block text-sm font-medium mb-1">Country *</label>
                            <input id="shipping_country" name="shipping_country" type="text" required
                                   value="{{ old('shipping_country', $defaultAddress?->country ?? 'India') }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-medium mb-1">Order / Tailoring Notes <span class="text-muted font-normal">(optional)</span></label>
                            <textarea id="notes" name="notes" rows="2" placeholder="Delivery timing preferences or continuous cut requests..."
                                      class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-muted pt-1">
                        <input type="checkbox" name="save_address" value="1" class="rounded border-linen text-crimson focus:ring-crimson">
                        <span>Save new address to my account</span>
                    </label>
                </div>

                {{-- Payment Method: Cash on Delivery --}}
                <div class="rounded-2xl border border-linen bg-white p-6">
                    <h2 class="font-editorial text-xl font-medium mb-3">Payment Method</h2>
                    <label class="flex items-start gap-3 rounded-xl border-2 border-crimson bg-ivory/50 p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" checked class="mt-1 text-crimson focus:ring-crimson">
                        <div>
                            <span class="block font-semibold text-sm text-ink">Cash on Delivery (COD)</span>
                            <span class="block text-xs text-muted mt-0.5">Pay in cash or UPI upon delivery of your handloom parcel at your doorstep.</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-linen bg-white p-6 space-y-5 sticky top-24">
                    <h2 class="font-editorial text-xl font-medium">Order Summary</h2>

                    <div class="divide-y divide-linen max-h-80 overflow-y-auto pr-1">
                        @foreach($cart->items as $item)
                            @php
                                $livePrice = $item->variant
                                    ? (float) $item->variant->effectivePrice()
                                    : (float) $item->product->price;
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium text-ink truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-muted">
                                        {{ $item->variant?->label() ?? $item->product->fabric_type }}
                                        · Qty: {{ $item->quantity }}
                                    </p>
                                </div>
                                <span class="font-semibold text-ink shrink-0">&#8377;{{ number_format($livePrice * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <dl class="space-y-2.5 text-sm pt-3 border-t border-linen">
                        <div class="flex justify-between">
                            <dt class="text-muted">Subtotal</dt>
                            <dd>&#8377;{{ number_format($summary['subtotal'], 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted">Shipping Charges</dt>
                            <dd>{{ $summary['shipping_cost'] > 0 ? '₹'.number_format($summary['shipping_cost'], 2) : 'Free' }}</dd>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-linen text-lg font-semibold text-ink">
                            <dt>Payable on Delivery</dt>
                            <dd class="text-crimson">&#8377;{{ number_format($summary['total'], 2) }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="w-full rounded-full bg-crimson py-3.5 text-sm font-medium text-ivory hover:bg-crimson-dark transition shadow-sm">
                        Place Cash on Delivery Order
                    </button>
                    <p class="text-[11px] text-center text-muted">
                        Inventory is reserved atomically and verified at placement.
                    </p>
                </div>
            </div>
        </form>
    </section>
</x-layouts.app>
