@php $isEdit = $category->exists; @endphp

<x-layouts.admin :title="($isEdit ? 'Edit Category' : 'New Category') . ' — VastraLoom Admin'">
    <div class="max-w-2xl space-y-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex text-sm text-muted hover:text-crimson">&larr; Back to Categories</a>

        <div class="rounded-2xl border border-linen bg-white p-6 sm:p-8">
            <h1 class="font-editorial text-2xl font-medium text-ink mb-6">
                {{ $isEdit ? "Edit Category: {$category->name}" : 'Create Category' }}
            </h1>

            <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-4">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Category Name *</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $category->name) }}"
                           class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="slug" class="block text-sm font-medium mb-1">Slug <span class="text-muted font-normal">(auto if blank)</span></label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium mb-1">Sort Order</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                               class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-xl border border-linen bg-ivory/40 px-4 py-2.5 text-sm">{{ old('description', $category->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium mb-1">Category Image</label>
                    <input id="image" name="image" type="file" accept="image/*" class="text-sm text-muted">
                </div>

                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded border-linen text-crimson">
                    <span>Active on storefront</span>
                </label>

                <div class="pt-2">
                    <button type="submit" class="rounded-full bg-crimson text-ivory px-6 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                        {{ $isEdit ? 'Save Category' : 'Create Category' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
