<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Wishlist;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase2DatabaseAndModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_expected_tables_and_columns_exist(): void
    {
        foreach ([
            'users',
            'categories',
            'products',
            'product_variants',
            'product_images',
            'carts',
            'cart_items',
            'addresses',
            'orders',
            'order_items',
            'wishlists',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }

        $this->assertTrue(Schema::hasColumns('users', ['role', 'phone']));
        $this->assertTrue(Schema::hasColumns('products', ['category_id', 'sku', 'fabric_type', 'price', 'stock_quantity', 'deleted_at']));
        $this->assertTrue(Schema::hasColumns('orders', ['order_number', 'status', 'payment_method', 'payment_status', 'total', 'deleted_at']));
    }

    public function test_user_role_is_protected_against_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'secret123',
            'role' => User::ROLE_ADMIN,
        ]);

        $user->refresh();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_public_image_urls_follow_the_configured_storage_disk(): void
    {
        config([
            'filesystems.disks.public.driver' => 's3',
            'filesystems.disks.public.root' => '',
            'filesystems.disks.public.key' => 'test-key',
            'filesystems.disks.public.secret' => 'test-secret',
            'filesystems.disks.public.region' => 'us-east-1',
            'filesystems.disks.public.bucket' => 'thread-loom',
            'filesystems.disks.public.url' => 'https://images.example.test',
        ]);
        Storage::forgetDisk('public');

        $productImage = new ProductImage(['path' => 'products/swatches/sample.svg']);
        $category = new Category(['image_path' => 'categories/sample.svg']);

        $this->assertSame('https://images.example.test/products/swatches/sample.svg', $productImage->url());
        $this->assertSame('https://images.example.test/categories/sample.svg', $category->imageUrl());
    }

    public function test_seeder_populates_realistic_catalog_idempotently(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('products', 14);
        $this->assertSame(32, ProductVariant::count());
        $this->assertSame(32, ProductImage::count());

        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($customer->isAdmin());
        $this->assertCount(1, $customer->addresses);

        $sareeCategory = Category::where('slug', 'sarees')->firstOrFail();
        $this->assertCount(3, $sareeCategory->products);

        $kanjeevaram = Product::where('sku', 'SAR-KNJ-001')->with(['variants', 'images', 'primaryImage'])->firstOrFail();
        $this->assertCount(3, $kanjeevaram->variants);
        $this->assertCount(3, $kanjeevaram->images);
        $this->assertNotNull($kanjeevaram->primaryImage);
        $this->assertSame(17, $kanjeevaram->totalStock());
    }

    public function test_ecommerce_relationships_and_foreign_key_constraints_work(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $address = $customer->addresses()->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->firstOrFail();
        $variant = $product->variants()->firstOrFail();

        $cart = Cart::create(['user_id' => $customer->id]);
        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 3,
            'unit_price' => $variant->effectivePrice(),
        ]);

        $this->assertSame(1260.0, $cart->fresh('items')->subtotal());
        $this->assertSame(3, $cart->fresh('items')->totalQuantity());
        $this->assertTrue($cartItem->product->is($product));
        $this->assertTrue($cartItem->variant->is($variant));

        $order = Order::create([
            'order_number' => 'TX-20261212-0001',
            'user_id' => $customer->id,
            'address_id' => $address->id,
            'status' => Order::STATUS_PENDING,
            'payment_method' => Order::PAYMENT_METHOD_COD,
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
            'subtotal' => 1260.00,
            'shipping_cost' => 0.00,
            'tax_amount' => 0.00,
            'total' => 1260.00,
            'shipping_name' => $address->full_name,
            'shipping_email' => $customer->email,
            'shipping_phone' => $address->phone,
            'shipping_address_line_1' => $address->address_line_1,
            'shipping_city' => $address->city,
            'shipping_state' => $address->state,
            'shipping_postal_code' => $address->postal_code,
            'shipping_country' => $address->country,
            'placed_at' => now(),
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_label' => $variant->label(),
            'sku' => $variant->sku,
            'quantity' => 3,
            'unit_price' => $variant->effectivePrice(),
            'line_total' => 1260.00,
        ]);

        $this->assertTrue($order->user->is($customer));
        $this->assertTrue($order->address->is($address));
        $this->assertCount(1, $order->items);
        $this->assertTrue($orderItem->order->is($order));

        Wishlist::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        $this->assertCount(1, $customer->wishlists);

        $this->expectException(QueryException::class);
        Wishlist::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }
}
