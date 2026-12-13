<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase5CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_adding_products_and_variants_to_cart(): void
    {
        $product = Product::where('sku', 'SAR-KNJ-001')->with('variants')->firstOrFail();
        $variant = $product->variants->get(1);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($variant->color_name)
            ->assertSee($variant->sku)
            ->assertSee('29,600.00');
    }

    public function test_updating_cart_item_quantity(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $item = CartItem::firstOrFail();

        $this->actingAs($customer)
            ->patch(route('cart.items.update', $item), ['quantity' => 5])
            ->assertRedirect(route('cart.index'));

        $this->assertSame(5, $item->fresh()->quantity);
    }

    public function test_removing_item_and_clearing_cart(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $saree = Product::where('sku', 'SAR-KNJ-001')->firstOrFail();
        $cotton = Product::where('sku', 'FAB-MUL-004')->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store'), ['product_id' => $saree->id, 'quantity' => 1]);
        $this->actingAs($customer)->post(route('cart.store'), ['product_id' => $cotton->id, 'quantity' => 2]);

        $this->assertDatabaseCount('cart_items', 2);

        $firstItem = CartItem::firstOrFail();
        $this->actingAs($customer)
            ->delete(route('cart.items.destroy', $firstItem))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('cart_items', 1);

        $this->actingAs($customer)
            ->delete(route('cart.clear'))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_rejects_quantities_exceeding_available_stock(): void
    {
        $product = Product::where('sku', 'SAR-KNJ-001')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();
        $stock = $variant->stock_quantity;

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => $stock + 1,
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_cart_persists_and_merges_on_login(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 3,
        ])->assertRedirect();

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('account.profile'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($variant->color_name);
    }

    public function test_checkout_validates_shipping_fields_and_payment_method(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($customer)->get(route('checkout.index'))->assertOk();
        $token = session('checkout_token');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'checkout_token' => $token,
            'shipping_name' => '',
            'shipping_email' => 'invalid-email',
            'payment_method' => 'card',
        ])->assertSessionHasErrors([
            'shipping_name',
            'shipping_email',
            'shipping_phone',
            'shipping_address_line_1',
            'shipping_city',
            'shipping_state',
            'shipping_postal_code',
            'payment_method',
        ]);
    }

    public function test_successful_cod_order_and_inventory_decrement(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();
        $initialVariantStock = $variant->stock_quantity;
        $initialProductStock = $product->stock_quantity;

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 3,
        ]);

        // Tamper stored cart_item unit_price to ensure server recalculates from DB.
        CartItem::firstOrFail()->update(['unit_price' => 1.00]);

        $this->actingAs($customer)->get(route('checkout.index'))->assertOk();
        $token = session('checkout_token');

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'checkout_token' => $token,
            'shipping_name' => 'Meera Iyer',
            'shipping_email' => $customer->email,
            'shipping_phone' => '+91 98450 22002',
            'shipping_address_line_1' => '42 Weaver Lane',
            'city' => 'Bengaluru',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_postal_code' => '560038',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
            'notes' => 'Single continuous 3m cut please.',
        ]);

        $order = Order::with('items')->latest('id')->firstOrFail();
        $response->assertRedirect(route('checkout.confirmation', $order));

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(Order::PAYMENT_METHOD_COD, $order->payment_method);
        $this->assertSame(Order::PAYMENT_STATUS_PENDING, $order->payment_status);

        // 3 * 420.00 = 1260.00 (< 2999 threshold => +149 shipping = 1409.00)
        $this->assertSame('1260.00', $order->subtotal);
        $this->assertSame('149.00', $order->shipping_cost);
        $this->assertSame('1409.00', $order->total);

        $item = $order->items->firstOrFail();
        $this->assertSame($product->name, $item->product_name);
        $this->assertSame($variant->sku, $item->sku);
        $this->assertSame($variant->label(), $item->variant_label);
        $this->assertSame(3, $item->quantity);
        $this->assertSame('420.00', $item->unit_price);

        $this->assertSame($initialVariantStock - 3, $variant->fresh()->stock_quantity);
        $this->assertSame($initialProductStock - 3, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('cart_items', 0);

        $this->actingAs($customer)
            ->get(route('checkout.confirmation', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Cash on Delivery');
    }

    public function test_checkout_rejects_insufficient_stock_and_rolls_back_transaction(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();

        $firstProduct = Product::where('sku', 'FAB-MUL-004')->with('variants')->firstOrFail();
        $firstVariant = $firstProduct->variants->firstOrFail();
        $firstInitialStock = $firstVariant->stock_quantity;

        $secondProduct = Product::where('sku', 'SAR-KNJ-001')->with('variants')->firstOrFail();
        $secondVariant = $secondProduct->variants->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $firstProduct->id,
            'product_variant_id' => $firstVariant->id,
            'quantity' => 2,
        ]);

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $secondProduct->id,
            'product_variant_id' => $secondVariant->id,
            'quantity' => 3,
        ]);

        // Reduce second variant stock after adding to cart to trigger checkout-time shortage.
        $secondVariant->update(['stock_quantity' => 1]);

        $this->actingAs($customer)->get(route('checkout.index'))->assertOk();
        $token = session('checkout_token');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'checkout_token' => $token,
            'shipping_name' => 'Meera Iyer',
            'shipping_email' => $customer->email,
            'shipping_phone' => '+91 98450 22002',
            'shipping_address_line_1' => '42 Weaver Lane',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_postal_code' => '560038',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('cart');

        // Entire transaction rolled back: no order created, first variant untouched, cart preserved.
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame($firstInitialStock, $firstVariant->fresh()->stock_quantity);
        $this->assertSame(1, $secondVariant->fresh()->stock_quantity);
        $this->assertDatabaseCount('cart_items', 2);
    }

    public function test_duplicate_order_submission_is_prevented(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->get(route('checkout.index'))->assertOk();
        $token = session('checkout_token');

        $payload = [
            'checkout_token' => $token,
            'shipping_name' => 'Meera Iyer',
            'shipping_email' => $customer->email,
            'shipping_phone' => '+91 98450 22002',
            'shipping_address_line_1' => '42 Weaver Lane',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_postal_code' => '560038',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ];

        $this->actingAs($customer)->post(route('checkout.store'), $payload)->assertRedirect();

        // Add another item and replay old token -> rejected.
        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHasErrors('checkout_token');

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_customer_cannot_view_another_customers_order_confirmation(): void
    {
        $owner = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $other = User::factory()->create();
        $product = Product::where('sku', 'FAB-MUL-004')->firstOrFail();

        $this->actingAs($owner)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($owner)->get(route('checkout.index'))->assertOk();
        $this->actingAs($owner)->post(route('checkout.store'), [
            'checkout_token' => session('checkout_token'),
            'shipping_name' => 'Meera Iyer',
            'shipping_email' => $owner->email,
            'shipping_phone' => '+91 98450 22002',
            'shipping_address_line_1' => '42 Weaver Lane',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_postal_code' => '560038',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ]);

        $order = Order::firstOrFail();

        $this->actingAs($other)
            ->get(route('checkout.confirmation', $order))
            ->assertForbidden();

        $this->actingAs($other)
            ->get(route('account.orders.show', $order))
            ->assertForbidden();
    }
}
