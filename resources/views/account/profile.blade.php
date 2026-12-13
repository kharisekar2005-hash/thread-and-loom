<x-layouts.app title="My Account — VastraLoom">
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-linen">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold mb-1">Customer Account</p>
                <h1 class="font-editorial text-3xl font-medium text-ink">Hello, {{ $user->name }}</h1>
            </div>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('account.profile') }}" class="rounded-full bg-crimson text-ivory px-4 py-2 font-medium">Profile &amp; Addresses</a>
                <a href="{{ route('account.orders') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Order History</a>
                <a href="{{ route('account.wishlist') }}" class="rounded-full border border-linen bg-white px-4 py-2 font-medium hover:border-crimson transition">Wishlist</a>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Profile & Password Forms --}}
            <div class="lg:col-span-2 space-y-8">
                <div class="rounded-2xl border border-linen bg-white p-6">
                    <h2 class="font-editorial text-xl font-medium mb-4">Personal Information</h2>
                    <form action="{{ route('account.profile.update') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="profile_name" class="block text-sm font-medium mb-1">Full Name</label>
                            <input id="profile_name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="profile_email" class="block text-sm font-medium mb-1">Email Address</label>
                            <input id="profile_email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="profile_phone" class="block text-sm font-medium mb-1">Phone Number</label>
                            <input id="profile_phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="rounded-full bg-ink text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson transition">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-2xl border border-linen bg-white p-6">
                    <h2 class="font-editorial text-xl font-medium mb-4">Change Password</h2>
                    <form action="{{ route('account.password.update') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-medium mb-1">Current Password</label>
                            <input id="current_password" name="current_password" type="password" required
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="new_password" class="block text-sm font-medium mb-1">New Password</label>
                            <input id="new_password" name="password" type="password" required
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-medium mb-1">Confirm New Password</label>
                            <input id="new_password_confirmation" name="password_confirmation" type="password" required
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm focus:outline-none focus:border-crimson">
                        </div>

                        <div class="sm:col-span-3">
                            <button type="submit" class="rounded-full border border-ink px-6 py-2.5 text-sm font-medium hover:bg-ink hover:text-ivory transition">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Saved Addresses --}}
                <div class="rounded-2xl border border-linen bg-white p-6">
                    <h2 class="font-editorial text-xl font-medium mb-4">Saved Shipping Addresses</h2>

                    @if($addresses->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            @foreach($addresses as $address)
                                <div class="rounded-xl border border-linen bg-ivory/50 p-4 flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <span class="text-xs font-semibold uppercase tracking-wider text-crimson">{{ $address->label }}</span>
                                            @if($address->is_default)
                                                <span class="rounded-full bg-peacock/10 text-peacock px-2 py-0.5 text-[11px] font-medium">Default</span>
                                            @endif
                                        </div>
                                        <p class="font-medium text-sm text-ink">{{ $address->full_name }}</p>
                                        <p class="text-xs text-muted mt-1">{{ $address->formatted() }}</p>
                                        <p class="text-xs text-muted mt-1">{{ $address->phone }}</p>
                                    </div>
                                    <form action="{{ route('account.addresses.destroy', $address) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-crimson hover:underline">Remove</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <h3 class="text-sm font-semibold uppercase tracking-wider text-muted mb-3">Add New Address</h3>
                    <form action="{{ route('account.addresses.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <input name="label" type="text" placeholder="Label (Home, Studio)" value="{{ old('label', 'Home') }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="full_name" type="text" placeholder="Recipient Name" value="{{ old('full_name', $user->name) }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="phone" type="text" placeholder="Phone Number" value="{{ old('phone', $user->phone) }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="postal_code" type="text" placeholder="PIN / Postal Code" value="{{ old('postal_code') }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="address_line_1" type="text" placeholder="Street Address / House No." value="{{ old('address_line_1') }}" required class="sm:col-span-2 rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="address_line_2" type="text" placeholder="Landmark / Apartment (optional)" value="{{ old('address_line_2') }}" class="sm:col-span-2 rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="city" type="text" placeholder="City" value="{{ old('city') }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="state" type="text" placeholder="State" value="{{ old('state') }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <input name="country" type="text" value="{{ old('country', 'India') }}" required class="rounded-xl border border-linen bg-ivory/40 px-4 py-2 text-sm">
                        <label class="inline-flex items-center gap-2 text-sm text-muted">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-linen text-crimson">
                            <span>Set as default address</span>
                        </label>
                        <div class="sm:col-span-2">
                            <button type="submit" class="rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                                Save Address
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Recent Orders Sidebar --}}
            <div class="space-y-4">
                <div class="rounded-2xl border border-linen bg-white p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-editorial text-xl font-medium">Recent Orders</h2>
                        <a href="{{ route('account.orders') }}" class="text-xs text-crimson hover:underline">View All</a>
                    </div>
                    @forelse($recentOrders as $order)
                        <a href="{{ route('account.orders.show', $order) }}" class="block py-3 border-b border-linen/70 last:border-0 hover:bg-ivory/60 rounded-lg px-2 -mx-2 transition">
                            <div class="flex items-center justify-between text-sm font-medium">
                                <span>{{ $order->order_number }}</span>
                                <span>&#8377;{{ number_format((float) $order->total, 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-muted mt-1">
                                <span class="capitalize">{{ $order->status }}</span>
                                <span>{{ $order->items_count }} item(s)</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-muted">You have not placed any orders yet.</p>
                        <a href="{{ route('shop.index') }}" class="mt-3 inline-block text-sm font-medium text-crimson hover:underline">Explore textiles &rarr;</a>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
