<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->get();

        $fabricTypes = Product::active()
            ->select('fabric_type')
            ->distinct()
            ->orderBy('fabric_type')
            ->pluck('fabric_type');

        $query = Product::active()
            ->with(['category', 'primaryImage', 'activeVariants']);

        $activeCategory = null;
        if ($categorySlug = $request->string('category')->trim()->toString()) {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->search($search);
        }

        if ($fabric = $request->string('fabric')->trim()->toString()) {
            $query->where('fabric_type', $fabric);
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where(function ($q): void {
                $q->whereHas('activeVariants', fn ($vq) => $vq->where('stock_quantity', '>', 0))
                    ->orWhere(function ($pq): void {
                        $pq->whereDoesntHave('activeVariants')
                            ->where('stock_quantity', '>', 0);
                    });
            });
        }

        $sort = $request->string('sort')->toString() ?: 'featured';
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('storefront.shop', [
            'products' => $products,
            'categories' => $categories,
            'fabricTypes' => $fabricTypes,
            'activeCategory' => $activeCategory,
            'filters' => [
                'q' => $request->string('q')->trim()->toString(),
                'category' => $request->string('category')->trim()->toString(),
                'fabric' => $request->string('fabric')->trim()->toString(),
                'min_price' => $request->input('min_price', ''),
                'max_price' => $request->input('max_price', ''),
                'in_stock' => $request->boolean('in_stock'),
                'sort' => $sort,
            ],
        ]);
    }

    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);

        $request = request()->merge(['category' => $category->slug]);

        return $this->index($request);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'category',
            'activeVariants.images',
            'images',
        ]);

        $selectedVariant = $product->activeVariants->firstWhere('is_default', true)
            ?? $product->activeVariants->first();

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'primaryImage', 'activeVariants'])
            ->take(4)
            ->get();

        $isWishlisted = $request->user()
            ? $request->user()->wishlists()->where('product_id', $product->id)->exists()
            : false;

        return view('storefront.product', compact(
            'product',
            'selectedVariant',
            'relatedProducts',
            'isWishlisted'
        ));
    }
}
