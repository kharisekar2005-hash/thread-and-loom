<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase6AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_cannot_access_admin_management_routes(): void
    {
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();

        $this->actingAs($customer)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
    }

    public function test_admin_dashboard_displays_metrics_and_low_stock_alerts(): void
    {
        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $variant = ProductVariant::firstOrFail();
        $variant->update(['stock_quantity' => 2]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('VastraLoom Store Dashboard')
            ->assertSee($variant->sku)
            ->assertSee('2 left');
    }

    public function test_admin_can_manage_categories_and_cannot_delete_non_empty_category(): void
    {
        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $sarees = Category::where('slug', 'sarees')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $sarees))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $sarees->id, 'deleted_at' => null]);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Bridal Dupattas',
                'description' => 'Handwoven organza and tissue bridal dupattas.',
                'sort_order' => 7,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $created = Category::where('slug', 'bridal-dupattas')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $created), [
                'name' => 'Bridal Dupattas & Veils',
                'slug' => 'bridal-dupattas',
                'sort_order' => 8,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('Bridal Dupattas & Veils', $created->fresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $created))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSoftDeleted('categories', ['id' => $created->id]);
    }

    public function test_admin_can_create_update_products_and_manage_variant_inventory(): void
    {
        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $sarees = Category::where('slug', 'sarees')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $sarees->id,
                'name' => 'Paithani Peacock Silk Saree',
                'sku' => 'SAR-PAI-099',
                'fabric_type' => 'Mulberry Silk',
                'weave_pattern' => 'Paithani Tapestry',
                'gsm' => 150,
                'width_cm' => 116,
                'unit_type' => 'piece',
                'price' => 18500.00,
                'stock_quantity' => 5,
                'low_stock_threshold' => 3,
                'is_active' => 1,
                'is_featured' => 1,
                'variant_color_name' => 'Magenta Zari',
                'variant_color_hex' => '#9D174D',
                'variant_sku' => 'SAR-PAI-099-V1',
                'variant_stock' => 5,
            ])
            ->assertRedirect();

        $product = Product::where('sku', 'SAR-PAI-099')->firstOrFail();
        $this->assertSame(5, $product->stock_quantity);

        $this->actingAs($admin)
            ->post(route('admin.products.variants.store', $product), [
                'color_name' => 'Peacock Green',
                'color_hex' => '#0F766E',
                'size_label' => '6.2m with Blouse',
                'sku' => 'SAR-PAI-099-V2',
                'stock_quantity' => 7,
            ])
            ->assertRedirect();

        $this->assertSame(12, $product->fresh()->stock_quantity);

        $variant = ProductVariant::where('sku', 'SAR-PAI-099-V2')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.products.variants.update', [$product, $variant]), [
                'color_name' => 'Peacock Green',
                'color_hex' => '#0F766E',
                'size_label' => '6.2m with Blouse',
                'sku' => 'SAR-PAI-099-V2',
                'stock_quantity' => 10,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(15, $product->fresh()->stock_quantity);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_admin_can_update_order_status_and_cancellation_restores_stock(): void
    {
        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();
        $initialStock = $variant->stock_quantity;

        $cart = $customer->cart()->create();
        $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 4,
            'unit_price' => $variant->effectivePrice(),
        ]);

        $order = app(CheckoutService::class)->placeOrder($customer, $cart, [
            'shipping_name' => $customer->name,
            'shipping_email' => $customer->email,
            'shipping_phone' => '+91 98450 22002',
            'shipping_address_line_1' => '42 Weaver Lane',
            'shipping_city' => 'Bengaluru',
            'shipping_state' => 'Karnataka',
            'shipping_postal_code' => '560038',
            'shipping_country' => 'India',
            'payment_method' => 'cod',
        ]);

        $this->assertSame($initialStock - 4, $variant->fresh()->stock_quantity);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => Order::STATUS_CONFIRMED,
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);

        // Cancel order -> restores stock once
        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => Order::STATUS_CANCELLED,
                'payment_status' => Order::PAYMENT_STATUS_FAILED,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame($initialStock, $variant->fresh()->stock_quantity);

        // Updating an already-cancelled order does NOT double-restore stock
        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => Order::STATUS_CANCELLED,
                'payment_status' => Order::PAYMENT_STATUS_REFUNDED,
            ]);

        $this->assertSame($initialStock, $variant->fresh()->stock_quantity);
    }
}
