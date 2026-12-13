<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase3AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_cannot_assign_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ananya Sharma',
            'email' => 'ananya@example.com',
            'phone' => '+91 98111 22334',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('account.profile'));
        $this->assertAuthenticated();

        $user = User::where('email', 'ananya@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertFalse($user->isAdmin());
        $this->assertTrue(Hash::check('SecurePass123!', $user->password));
    }

    public function test_customer_can_login_logout_and_merge_guest_cart(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $product = Product::where('sku', 'FAB-MUL-004')->firstOrFail();

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('account.profile'));
        $this->assertAuthenticatedAs($customer);
        $this->assertSame(2, $customer->fresh('cart.items')->cart->totalQuantity());

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_guest_cart_merge_caps_quantity_at_current_variant_stock(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $variant = ProductVariant::where('sku', 'SAR-KNJ-001-V1')->firstOrFail();
        $product = $variant->product;
        $stock = $variant->stock_quantity;

        $userCart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $userCart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => $stock - 1,
            'unit_price' => $variant->effectivePrice(),
        ]);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 3,
        ])->assertRedirect();

        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('account.profile'));
        $this->assertSame(
            $stock,
            $customer->fresh('cart.items')->cart->items->firstOrFail()->quantity,
        );
        $response->assertSessionHas('status', fn (string $status): bool => str_contains($status, 'adjusted to current stock'));
    }

    public function test_production_admin_seeding_rejects_a_weak_password(): void
    {
        config([
            'app.env' => 'production',
            'app.admin_seed_password' => 'password',
        ]);

        $this->expectException(\RuntimeException::class);
        (new UserSeeder)->run();
    }

    public function test_production_user_seeding_does_not_create_the_demo_customer(): void
    {
        config([
            'app.env' => 'production',
            'app.admin_seed_password' => 'a-private-demo-password-with-32-chars',
        ]);

        User::factory()->create([
            'email' => 'admin@textilestore.local',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
        ]);

        (new UserSeeder)->run();

        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();
        $this->assertTrue(Hash::check('a-private-demo-password-with-32-chars', $admin->password));
        $this->assertDatabaseMissing('users', ['email' => 'customer@textilestore.local']);
    }

    public function test_protected_customer_routes_require_authentication_and_ownership(): void
    {
        $this->get('/account')->assertRedirect(route('login'));
        $this->get('/account/orders')->assertRedirect(route('login'));
        $this->get('/account/wishlist')->assertRedirect(route('login'));

        $owner = User::factory()->create();
        $other = User::factory()->create();

        $address = Address::create([
            'user_id' => $owner->id,
            'label' => 'Home',
            'full_name' => $owner->name,
            'phone' => '9999999999',
            'address_line_1' => '10 Silk Street',
            'city' => 'Varanasi',
            'state' => 'UP',
            'postal_code' => '221001',
            'country' => 'India',
        ]);

        $order = Order::create([
            'order_number' => 'TX-OWN-001',
            'user_id' => $owner->id,
            'status' => Order::STATUS_PENDING,
            'payment_method' => Order::PAYMENT_METHOD_COD,
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
            'subtotal' => 1000,
            'shipping_cost' => 0,
            'tax_amount' => 0,
            'total' => 1000,
            'shipping_name' => $owner->name,
            'shipping_email' => $owner->email,
            'shipping_phone' => '9999999999',
            'shipping_address_line_1' => '10 Silk Street',
            'shipping_city' => 'Varanasi',
            'shipping_state' => 'UP',
            'shipping_postal_code' => '221001',
            'shipping_country' => 'India',
            'placed_at' => now(),
        ]);

        $this->actingAs($other)
            ->get(route('account.orders.show', $order))
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('account.addresses.destroy', $address))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('account.orders.show', $order))
            ->assertOk()
            ->assertSee('TX-OWN-001');
    }

    public function test_admin_login_is_separate_and_blocks_customers_from_admin_routes(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $admin = User::where('email', 'admin@textilestore.local')->firstOrFail();

        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->post('/admin/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();

        $this->post('/logout');

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')
            ->assertOk()
            ->assertSee('VastraLoom Store Dashboard');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
