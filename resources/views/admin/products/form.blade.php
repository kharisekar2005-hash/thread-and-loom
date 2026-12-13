@php $isEdit = $product->exists; @endphp

<x-layouts.admin :title="($isEdit ? 'Edit Product' : 'New Product') . ' — VastraLoom Admin'">
    <div class="space-y-8">
        <a href="{{ route('admin.products.index') }}" class="inline-flex text-sm text-muted hover:text-crimson">&larr; Back to Products</a>

        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8">
            <h1 class="font-editorial text-2xl sm:text-3xl font-medium text-ink mb-6">
                {{ $isEdit ? "Edit Textile: {$product->name}" : 'Add New Textile Product' }}
            </h1>

            <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium mb-1">Product Name *</label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $product->name) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium mb-1">Category *</label>
                        <select id="category_id" name="category_id" required class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="sku" class="block text-sm font-medium mb-1">SKU *</label>
                        <input id="sku" name="sku" type="text" required value="{{ old('sku', $product->sku) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm font-mono">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium mb-1">Slug</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="unit_type" class="block text-sm font-medium mb-1">Selling Unit *</label>
                        <select id="unit_type" name="unit_type" required class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                            <option value="piece" @selected(old('unit_type', $product->unit_type) === 'piece')>Piece / Set</option>
                            <option value="meter" @selected(old('unit_type', $product->unit_type) === 'meter')>Per Meter</option>
                        </select>
                    </div>

                    <div>
                        <label for="fabric_type" class="block text-sm font-medium mb-1">Fabric Type *</label>
                        <input id="fabric_type" name="fabric_type" type="text" required value="{{ old('fabric_type', $product->fabric_type) }}"
                               placeholder="e.g. Mulberry Silk, Mulmul Cotton"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="weave_pattern" class="block text-sm font-medium mb-1">Weave / Craft</label>
                        <input id="weave_pattern" name="weave_pattern" type="text" value="{{ old('weave_pattern', $product->weave_pattern) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="gsm" class="block text-sm font-medium mb-1">GSM</label>
                            <input id="gsm" name="gsm" type="number" min="20" value="{{ old('gsm', $product->gsm) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label for="width_cm" class="block text-sm font-medium mb-1">Width (cm)</label>
                            <input id="width_cm" name="width_cm" type="number" min="20" value="{{ old('width_cm', $product->width_cm) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2.5 text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-medium mb-1">Price (&#8377;) *</label>
                        <input id="price" name="price" type="number" step="0.01" min="1" required value="{{ old('price', $product->price) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="compare_at_price" class="block text-sm font-medium mb-1">MRP / Compare At (&#8377;)</label>
                        <input id="compare_at_price" name="compare_at_price" type="number" step="0.01" min="1" value="{{ old('compare_at_price', $product->compare_at_price) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="stock_quantity" class="block text-sm font-medium mb-1">Base Stock *</label>
                            <input id="stock_quantity" name="stock_quantity" type="number" min="0" required value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label for="low_stock_threshold" class="block text-sm font-medium mb-1">Low Alert *</label>
                            <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" required value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}"
                                   class="w-full rounded-xl border border-linen bg-ivory/40 px-3 py-2.5 text-sm">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium mb-1">Short Description</label>
                    <input id="short_description" name="short_description" type="text" value="{{ old('short_description', $product->short_description) }}"
                           class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium mb-1">Full Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="care_instructions" class="block text-sm font-medium mb-1">Care Instructions</label>
                        <input id="care_instructions" name="care_instructions" type="text" value="{{ old('care_instructions', $product->care_instructions) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium mb-1">{{ $isEdit ? 'Upload Additional Image' : 'Primary Product Image' }}</label>
                        <input id="image" name="image" type="file" accept="image/*" class="text-sm text-muted">
                    </div>
                </div>

                @if(! $isEdit)
                    <div class="rounded-xl border border-linen bg-ivory/50 p-4 space-y-3">
                        <p class="text-xs uppercase tracking-wider text-muted font-semibold">Optional Initial Colour Variant</p>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                            <input name="variant_color_name" type="text" placeholder="Colour Name (e.g. Indigo)" value="{{ old('variant_color_name') }}" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                            <input name="variant_color_hex" type="text" placeholder="#1E3A5F" value="{{ old('variant_color_hex', '#8B2635') }}" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm font-mono">
                            <input name="variant_size_label" type="text" placeholder="Size / Cut Label" value="{{ old('variant_size_label') }}" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                            <input name="variant_sku" type="text" placeholder="Variant SKU" value="{{ old('variant_sku') }}" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm font-mono">
                            <input name="variant_stock" type="number" min="0" placeholder="Stock" value="{{ old('variant_stock') }}" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                        </div>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-6">
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-linen text-crimson">
                        <span>Active on storefront</span>
                    </label>

                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-linen text-crimson">
                        <span>Featured textile</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="rounded-full bg-crimson text-ivory px-7 py-3 text-sm font-medium hover:bg-crimson-dark transition">
                        {{ $isEdit ? 'Save Product Changes' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Variants & Images Management (when editing) --}}
        @if($isEdit)
            <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8 space-y-6">
                <h2 class="font-editorial text-2xl font-medium">Colour Variants &amp; Inventory</h2>

                @if($product->variants->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($product->variants as $variant)
                            <div class="rounded-xl border border-linen p-4 flex flex-col lg:flex-row lg:items-center gap-3">
                                <form action="{{ route('admin.products.variants.update', [$product, $variant]) }}" method="POST" class="flex-1 grid grid-cols-2 sm:grid-cols-6 gap-2.5 items-center">
                                    @csrf
                                    @method('PATCH')
                                    <input name="color_name" type="text" value="{{ $variant->color_name }}" required class="rounded-lg border border-linen px-3 py-1.5 text-sm">
                                    <input name="color_hex" type="text" value="{{ $variant->color_hex }}" required class="rounded-lg border border-linen px-3 py-1.5 text-sm font-mono">
                                    <input name="size_label" type="text" value="{{ $variant->size_label }}" placeholder="Cut/Size" class="rounded-lg border border-linen px-3 py-1.5 text-sm">
                                    <input name="sku" type="text" value="{{ $variant->sku }}" required class="rounded-lg border border-linen px-3 py-1.5 text-sm font-mono">
                                    <input name="stock_quantity" type="number" min="0" value="{{ $variant->stock_quantity }}" required class="rounded-lg border border-linen px-3 py-1.5 text-sm">
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="inline-flex items-center gap-1 text-xs">
                                            <input type="checkbox" name="is_active" value="1" @checked($variant->is_active) class="rounded border-linen text-crimson">
                                            <span>Active</span>
                                        </label>
                                        <button type="submit" class="rounded-full bg-ink text-ivory px-3 py-1.5 text-xs font-medium hover:bg-crimson">Save</button>
                                    </div>
                                </form>

                                <form action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-crimson hover:underline">Delete</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="rounded-xl border border-dashed border-linen bg-ivory/40 p-4 space-y-3">
                    @csrf
                    <p class="text-xs uppercase tracking-wider text-muted font-semibold">Add New Colourway</p>
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                        <input name="color_name" type="text" required placeholder="Colour Name" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                        <input name="color_hex" type="text" required placeholder="#1E3A5F" value="#8B2635" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm font-mono">
                        <input name="size_label" type="text" placeholder="Cut / Size" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                        <input name="sku" type="text" required placeholder="Variant SKU" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm font-mono">
                        <input name="stock_quantity" type="number" min="0" required placeholder="Stock" class="rounded-xl border border-linen bg-white px-3 py-2 text-sm">
                        <button type="submit" class="rounded-full bg-crimson text-ivory py-2 text-sm font-medium hover:bg-crimson-dark">Add Variant</button>
                    </div>
                </form>

                @if($product->images->isNotEmpty())
                    <div class="pt-4 border-t border-linen">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-muted mb-3">Product Images</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                            @foreach($product->images as $image)
                                <div class="rounded-xl border border-linen overflow-hidden bg-sand">
                                    <div class="aspect-square">
                                        <x-product-media :src="$image->url()" :label="$image->alt_text ?? $product->name" />
                                    </div>
                                    <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="POST" class="p-2 bg-white text-center">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-crimson hover:underline">Remove</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-layouts.admin>
