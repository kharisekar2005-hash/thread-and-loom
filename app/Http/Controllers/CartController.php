<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request, CartService $cartService): View
    {
        $cart = $cartService->getCurrentCart($request);
        $summary = $cartService->calculateSummary($cart);

        return view('storefront.cart', compact('cart', 'summary'));
    }

    public function store(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $product = Product::active()->findOrFail($validated['product_id']);
        $variant = null;

        if (! empty($validated['product_variant_id'])) {
            $variant = ProductVariant::where('product_id', $product->id)
                ->where('is_active', true)
                ->findOrFail($validated['product_variant_id']);
        } elseif ($product->activeVariants()->exists()) {
            $variant = $product->activeVariants()->orderByDesc('is_default')->first();
        }

        $cartService->addItem($request, $product, $variant, (int) $validated['quantity']);

        return back()->with('status', "{$product->name} added to your shopping bag.");
    }

    public function update(Request $request, CartItem $cartItem, CartService $cartService): RedirectResponse
    {
        $cart = $cartService->getCurrentCart($request);
        abort_if(! $cart || $cartItem->cart_id !== $cart->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $cartService->updateItemQuantity($cartItem, (int) $validated['quantity']);

        return redirect()->route('cart.index')
            ->with('status', 'Shopping bag quantity updated.');
    }

    public function destroy(Request $request, CartItem $cartItem, CartService $cartService): RedirectResponse
    {
        $cart = $cartService->getCurrentCart($request);
        abort_if(! $cart || $cartItem->cart_id !== $cart->id, 403);

        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('status', 'Item removed from your shopping bag.');
    }

    public function clear(Request $request, CartService $cartService): RedirectResponse
    {
        if ($cart = $cartService->getCurrentCart($request)) {
            $cartService->clearCart($cart);
        }

        return redirect()->route('cart.index')
            ->with('status', 'Your shopping bag has been cleared.');
    }
}
