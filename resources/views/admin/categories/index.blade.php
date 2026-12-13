<x-layouts.admin title="Categories — VastraLoom Admin">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-zari font-semibold">Catalogue Structure</p>
                <h1 class="font-editorial text-3xl font-medium text-ink">Categories</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex rounded-full bg-crimson text-ivory px-5 py-2.5 text-sm font-medium hover:bg-crimson-dark transition">
                + New Category
            </a>
        </div>

        <div class="rounded-2xl border border-linen bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sand/60 text-xs uppercase text-muted border-b border-linen">
                        <tr>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Slug</th>
                            <th class="py-3 px-4">Products</th>
                            <th class="py-3 px-4">Sort</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-linen/70">
                        @foreach($categories as $category)
                            <tr>
                                <td class="py-3 px-4 font-medium text-ink">{{ $category->name }}</td>
                                <td class="py-3 px-4 text-muted text-xs">{{ $category->slug }}</td>
                                <td class="py-3 px-4">{{ $category->products_count }}</td>
                                <td class="py-3 px-4">{{ $category->sort_order }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $category->is_active ? 'bg-peacock/10 text-peacock' : 'bg-sand text-muted' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-medium text-ink hover:text-crimson">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-crimson hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $categories->links() }}
    </div>
</x-layouts.admin>
