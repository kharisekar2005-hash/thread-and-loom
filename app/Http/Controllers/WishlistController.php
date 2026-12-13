<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $wishlists = $request->user()
            ->wishlists()
            ->with(['product.category', 'product.primaryImage', 'product.activeVariants'])
            ->latest()
            ->get()
            ->filter(fn (Wishlist $w): bool => $w->product !== null && $w->product->is_active);

        return view('account.wishlist', compact('wishlists'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $existing = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Removed from your saved textiles.';
        } else {
            Wishlist::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ]);
            $message = 'Saved to your wishlist.';
        }

        return back()->with('status', $message);
    }
}
