<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const FREE_SHIPPING_THRESHOLD = 2999.00;

    public const STANDARD_SHIPPING_COST = 149.00;

    public function getCurrentCart(Request $request, bool $createIfMissing = false): ?Cart
    {
        $user = $request->user();
        $session = $request->session();
        $sessionId = $session->getId();

        if ($user) {
            $cart = Cart::where('user_id', $user->id)->first();
            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => $user->id]);
            }

            return $cart?->load(['items.product.primaryImage', 'items.variant']);
        }

        $cart = null;
        if ($cartId = $session->get('cart_id')) {
            $cart = Cart::whereNull('user_id')->find($cartId);
        }

        if (! $cart && $sessionId !== '') {
            $cart = Cart::whereNull('user_id')->where('session_id', $sessionId)->first();
            if ($cart) {
                $session->put('cart_id', $cart->id);
            }
        }

        if (! $cart && $createIfMissing) {
            $cart = Cart::create(['session_id' => $sessionId]);
            $session->put('cart_id', $cart->id);
        }

        return $cart?->load(['items.product.primaryImage', 'items.variant']);
    }

    public function getItemCount(Request $request): int
    {
        $cart = $this->getCurrentCart($request);

        return $cart ? $cart->totalQuantity() : 0;
    }

    public function addItem(Request $request, Product $product, ?ProductVariant $variant, int $quantity): CartItem
    {
        $cart = $this->getCurrentCart($request, true);
        $unitPrice = (float) ($variant ? $variant->effectivePrice() : $product->price);
        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;

        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $newQuantity = ($existing ? $existing->quantity : 0) + $quantity;
        if ($newQuantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available in stock for this selection.",
            ]);
        }

        if ($existing) {
            $existing->quantity = $newQuantity;
            $existing->unit_price = $unitPrice;
            $existing->save();

            return $existing;
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }

    public function updateItemQuantity(CartItem $item, int $quantity): CartItem
    {
        $item->loadMissing(['product', 'variant']);

        $product = $item->product;
        $variant = $item->variant;

        if (! $product || ! $product->is_active || ($variant && ! $variant->is_active)) {
            throw ValidationException::withMessages([
                'quantity' => 'This textile item is no longer available.',
            ]);
        }

        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
        if ($quantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableStock} unit(s) available for {$product->name}.",
            ]);
        }

        $item->quantity = $quantity;
        $item->unit_price = (float) ($variant ? $variant->effectivePrice() : $product->price);
        $item->save();

        return $item;
    }

    public function clearCart(Cart $cart): void
    {
        $cart->items()->delete();
    }

    /**
     * Calculate authoritative server-side totals for a cart.
     *
     * @return array{subtotal: float, shipping_cost: float, tax_amount: float, total: float, free_shipping_remaining: float}
     */
    public function calculateSummary(?Cart $cart): array
    {
        if (! $cart || $cart->items->isEmpty()) {
            return [
                'subtotal' => 0.00,
                'shipping_cost' => 0.00,
                'tax_amount' => 0.00,
                'total' => 0.00,
                'free_shipping_remaining' => self::FREE_SHIPPING_THRESHOLD,
            ];
        }

        $subtotal = 0.00;
        foreach ($cart->items as $item) {
            $livePrice = $item->variant
                ? (float) $item->variant->effectivePrice()
                : (float) ($item->product?->price ?? $item->unit_price);
            $subtotal += $livePrice * $item->quantity;
        }

        $subtotal = round($subtotal, 2);
        $shippingCost = $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0.00 : self::STANDARD_SHIPPING_COST;
        $taxAmount = 0.00;
        $total = round($subtotal + $shippingCost + $taxAmount, 2);
        $remaining = max(0.00, round(self::FREE_SHIPPING_THRESHOLD - $subtotal, 2));

        return [
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'free_shipping_remaining' => $remaining,
        ];
    }

    public function mergeSessionCartIntoUser(string $previousSessionId, User $user, ?int $guestCartId = null): int
    {
        $guestCart = null;

        if ($guestCartId) {
            $guestCart = Cart::with('items')->whereNull('user_id')->find($guestCartId);
        }

        if (! $guestCart && $previousSessionId !== '') {
            $guestCart = Cart::with('items')
                ->whereNull('user_id')
                ->where('session_id', $previousSessionId)
                ->first();
        }

        if (! $guestCart || $guestCart->items->isEmpty()) {
            $guestCart?->delete();

            return 0;
        }

        $unmergedQuantity = 0;

        DB::transaction(function () use ($guestCart, $user, &$unmergedQuantity): void {
            $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

            foreach ($guestCart->items->sortBy('product_id') as $guestItem) {
                $product = Product::whereKey($guestItem->product_id)
                    ->lockForUpdate()
                    ->first();

                $variant = $guestItem->product_variant_id
                    ? ProductVariant::whereKey($guestItem->product_variant_id)
                        ->where('product_id', $guestItem->product_id)
                        ->lockForUpdate()
                        ->first()
                    : null;

                if (! $product || ! $product->is_active || ($guestItem->product_variant_id && (! $variant || ! $variant->is_active))) {
                    $unmergedQuantity += $guestItem->quantity;

                    continue;
                }

                $existing = $userCart->items()
                    ->where('product_id', $guestItem->product_id)
                    ->where('product_variant_id', $guestItem->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                $availableStock = $variant?->stock_quantity ?? $product->stock_quantity;
                $quantityToMerge = min(
                    $guestItem->quantity,
                    max(0, $availableStock - ($existing?->quantity ?? 0)),
                );
                $unmergedQuantity += $guestItem->quantity - $quantityToMerge;

                if ($quantityToMerge === 0) {
                    continue;
                }

                if ($existing) {
                    $existing->quantity += $quantityToMerge;
                    $existing->unit_price = (float) ($variant?->effectivePrice() ?? $product->price);
                    $existing->save();
                } else {
                    $userCart->items()->create([
                        'product_id' => $guestItem->product_id,
                        'product_variant_id' => $guestItem->product_variant_id,
                        'quantity' => $quantityToMerge,
                        'unit_price' => (float) ($variant?->effectivePrice() ?? $product->price),
                    ]);
                }
            }

            $guestCart->delete();
        });

        return $unmergedQuantity;
    }
}
