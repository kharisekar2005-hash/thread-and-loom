<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Place a Cash on Delivery order inside an atomic transaction with stock locking.
     *
     * @param  array<string, mixed>  $data
     */
    public function placeOrder(User $user, Cart $cart, array $data): Order
    {
        return DB::transaction(function () use ($user, $cart, $data): Order {
            $lockedCart = Cart::with('items')
                ->whereKey($cart->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedCart || $lockedCart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping bag is empty.',
                ]);
            }

            $orderItemsPayload = [];
            $subtotal = 0.00;
            $productsToSync = [];

            foreach ($lockedCart->items->sortBy('product_id') as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One of the textiles in your bag is no longer available.',
                    ]);
                }

                $variant = null;
                if ($item->product_variant_id) {
                    $variant = ProductVariant::whereKey($item->product_variant_id)
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $variant || ! $variant->is_active) {
                        throw ValidationException::withMessages([
                            'cart' => "Selected colourway for {$product->name} is no longer available.",
                        ]);
                    }

                    if ($variant->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Insufficient stock for {$product->name} ({$variant->color_name}). Only {$variant->stock_quantity} left.",
                        ]);
                    }

                    $unitPrice = (float) $variant->effectivePrice();
                    $variantLabel = $variant->label();
                    $sku = $variant->sku;
                } else {
                    if ($product->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Insufficient stock for {$product->name}. Only {$product->stock_quantity} left.",
                        ]);
                    }

                    $unitPrice = (float) $product->price;
                    $variantLabel = null;
                    $sku = $product->sku;
                }

                $lineTotal = round($unitPrice * $item->quantity, 2);
                $subtotal += $lineTotal;

                $orderItemsPayload[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'product_name' => $product->name,
                    'variant_label' => $variantLabel,
                    'sku' => $sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $shippingCost = $subtotal >= CartService::FREE_SHIPPING_THRESHOLD
                ? 0.00
                : CartService::STANDARD_SHIPPING_COST;
            $taxAmount = 0.00;
            $total = round($subtotal + $shippingCost + $taxAmount, 2);

            $addressId = null;
            if (! empty($data['address_id'])) {
                $address = Address::where('user_id', $user->id)->find($data['address_id']);
                $addressId = $address?->id;
            } elseif (! empty($data['save_address'])) {
                $newAddress = $user->addresses()->create([
                    'label' => 'Shipping',
                    'full_name' => $data['shipping_name'],
                    'phone' => $data['shipping_phone'],
                    'address_line_1' => $data['shipping_address_line_1'],
                    'address_line_2' => $data['shipping_address_line_2'] ?? null,
                    'city' => $data['shipping_city'],
                    'state' => $data['shipping_state'],
                    'postal_code' => $data['shipping_postal_code'],
                    'country' => $data['shipping_country'],
                    'is_default' => $user->addresses()->doesntExist(),
                ]);
                $addressId = $newAddress->id;
            }

            $order = Order::create([
                'order_number' => $this->generateUniqueOrderNumber(),
                'user_id' => $user->id,
                'address_id' => $addressId,
                'status' => Order::STATUS_PENDING,
                'payment_method' => Order::PAYMENT_METHOD_COD,
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'shipping_name' => $data['shipping_name'],
                'shipping_email' => $data['shipping_email'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address_line_1' => $data['shipping_address_line_1'],
                'shipping_address_line_2' => $data['shipping_address_line_2'] ?? null,
                'shipping_city' => $data['shipping_city'],
                'shipping_state' => $data['shipping_state'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'shipping_country' => $data['shipping_country'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($orderItemsPayload as $payload) {
                $order->items()->create([
                    'product_id' => $payload['product']->id,
                    'product_variant_id' => $payload['variant']?->id,
                    'product_name' => $payload['product_name'],
                    'variant_label' => $payload['variant_label'],
                    'sku' => $payload['sku'],
                    'quantity' => $payload['quantity'],
                    'unit_price' => $payload['unit_price'],
                    'line_total' => $payload['line_total'],
                ]);

                if ($payload['variant']) {
                    $payload['variant']->decrement('stock_quantity', $payload['quantity']);
                    $productsToSync[$payload['product']->id] = $payload['product'];
                } else {
                    $payload['product']->decrement('stock_quantity', $payload['quantity']);
                }
            }

            foreach ($productsToSync as $product) {
                $variantTotal = (int) $product->variants()->where('is_active', true)->sum('stock_quantity');
                $product->update(['stock_quantity' => $variantTotal]);
            }

            $lockedCart->items()->delete();

            return $order->load('items');
        });
    }

    private function generateUniqueOrderNumber(): string
    {
        do {
            $candidate = 'VL-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::withTrashed()->where('order_number', $candidate)->exists());

        return $candidate;
    }
}
