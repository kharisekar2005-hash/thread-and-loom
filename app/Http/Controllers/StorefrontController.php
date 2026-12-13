<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::active()
            ->featured()
            ->with(['category', 'primaryImage', 'activeVariants'])
            ->latest()
            ->take(8)
            ->get();

        $bestSellers = Product::active()
            ->with(['category', 'primaryImage', 'activeVariants'])
            ->withSum('orderItems as units_sold', 'quantity')
            ->orderByDesc('units_sold')
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->take(4)
            ->get();

        $heroProduct = $featuredProducts->first();

        return view('storefront.home', compact(
            'categories',
            'featuredProducts',
            'bestSellers',
            'heroProduct'
        ));
    }
}
