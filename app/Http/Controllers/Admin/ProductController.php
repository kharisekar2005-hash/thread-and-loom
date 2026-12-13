<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with(['category', 'primaryImage', 'variants']);

        if ($q = $request->string('q')->trim()->toString()) {
            $query->search($q);
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($stockFilter = $request->string('stock')->toString()) {
            match ($stockFilter) {
                'low' => $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->where('stock_quantity', '>', 0),
                'out' => $query->where('stock_quantity', '<=', 0),
                default => null,
            };
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $product = new Product([
            'unit_type' => 'piece',
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $product = DB::transaction(function () use ($request, $data): Product {
            $slug = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
            if (Product::withTrashed()->where('slug', $slug)->exists()) {
                $slug .= '-'.strtolower(Str::random(4));
            }

            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'sku' => strtoupper($data['sku']),
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'fabric_type' => $data['fabric_type'],
                'weave_pattern' => $data['weave_pattern'] ?? null,
                'gsm' => $data['gsm'] ?? null,
                'width_cm' => $data['width_cm'] ?? null,
                'unit_type' => $data['unit_type'],
                'price' => $data['price'],
                'compare_at_price' => $data['compare_at_price'] ?? null,
                'stock_quantity' => (int) $data['stock_quantity'],
                'low_stock_threshold' => (int) $data['low_stock_threshold'],
                'care_instructions' => $data['care_instructions'] ?? null,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
            ]);

            $variant = null;
            if (! empty($data['variant_color_name'])) {
                $variantStock = (int) ($data['variant_stock'] ?? $data['stock_quantity']);
                $variant = $product->variants()->create([
                    'color_name' => $data['variant_color_name'],
                    'color_hex' => $data['variant_color_hex'] ?? '#8B2635',
                    'size_label' => $data['variant_size_label'] ?? null,
                    'sku' => strtoupper($data['variant_sku'] ?: $product->sku.'-V1'),
                    'stock_quantity' => $variantStock,
                    'is_default' => true,
                    'is_active' => true,
                ]);
                $product->update(['stock_quantity' => $variantStock]);
            }

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $product->images()->create([
                    'product_variant_id' => $variant?->id,
                    'path' => $path,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('status', 'Textile product created. You can add additional colour variants and images below.');
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images', 'category']);
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $product, $data): void {
            $slug = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'sku' => strtoupper($data['sku']),
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'fabric_type' => $data['fabric_type'],
                'weave_pattern' => $data['weave_pattern'] ?? null,
                'gsm' => $data['gsm'] ?? null,
                'width_cm' => $data['width_cm'] ?? null,
                'unit_type' => $data['unit_type'],
                'price' => $data['price'],
                'compare_at_price' => $data['compare_at_price'] ?? null,
                'stock_quantity' => $product->variants()->where('is_active', true)->exists()
                    ? (int) $product->variants()->where('is_active', true)->sum('stock_quantity')
                    : (int) $data['stock_quantity'],
                'low_stock_threshold' => (int) $data['low_stock_threshold'],
                'care_instructions' => $data['care_instructions'] ?? null,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                $product->images()->create([
                    'path' => $path,
                    'alt_text' => $product->name,
                    'is_primary' => ! $hasPrimary,
                    'sort_order' => (int) ($product->images()->max('sort_order') ?? 0) + 1,
                ]);
            }
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('status', 'Product details saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('status', 'Product archived.');
    }

    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'color_name' => ['required', 'string', 'max:60'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'size_label' => ['nullable', 'string', 'max:40'],
            'sku' => ['required', 'string', 'max:64', 'unique:product_variants,sku'],
            'price_override' => ['nullable', 'numeric', 'min:1', 'max:999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $product, $validated): void {
            if ($request->boolean('is_default')) {
                $product->variants()->update(['is_default' => false]);
            }

            $product->variants()->create([
                'color_name' => $validated['color_name'],
                'color_hex' => strtoupper($validated['color_hex']),
                'size_label' => $validated['size_label'] ?? null,
                'sku' => strtoupper($validated['sku']),
                'price_override' => $validated['price_override'] ?? null,
                'stock_quantity' => (int) $validated['stock_quantity'],
                'is_default' => $request->boolean('is_default') || $product->variants()->doesntExist(),
                'is_active' => true,
            ]);

            $this->syncProductStock($product);
        });

        return back()->with('status', 'Colour variant added.');
    }

    public function updateVariant(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        $validated = $request->validate([
            'color_name' => ['required', 'string', 'max:60'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'size_label' => ['nullable', 'string', 'max:40'],
            'sku' => ['required', 'string', 'max:64', Rule::unique('product_variants', 'sku')->ignore($variant->id)],
            'price_override' => ['nullable', 'numeric', 'min:1', 'max:999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $product, $variant, $validated): void {
            $variant->update([
                'color_name' => $validated['color_name'],
                'color_hex' => strtoupper($validated['color_hex']),
                'size_label' => $validated['size_label'] ?? null,
                'sku' => strtoupper($validated['sku']),
                'price_override' => $validated['price_override'] ?? null,
                'stock_quantity' => (int) $validated['stock_quantity'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncProductStock($product);
        });

        return back()->with('status', 'Variant inventory updated.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        DB::transaction(function () use ($product, $variant): void {
            $variant->delete();
            $this->syncProductStock($product);
        });

        return back()->with('status', 'Variant removed.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('status', 'Image removed.');
    }

    private function syncProductStock(Product $product): void
    {
        if ($product->variants()->exists()) {
            $product->update([
                'stock_quantity' => (int) $product->variants()->where('is_active', true)->sum('stock_quantity'),
            ]);
        }
    }
}
