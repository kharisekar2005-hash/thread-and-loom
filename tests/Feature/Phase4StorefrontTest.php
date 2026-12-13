<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_categories_featured_and_best_sellers_from_database(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('VastraLoom')
            ->assertSee('Sarees')
            ->assertSee('Cotton Fabrics')
            ->assertSee('Kanjeevaram Pure Mulberry Silk Saree')
            ->assertSee('Featured Textiles')
            ->assertSee('Best Sellers');
    }

    public function test_shop_catalogue_supports_search_filters_and_sorting(): void
    {
        $this->get('/shop')
            ->assertOk()
            ->assertSee('All Heritage Textiles')
            ->assertSee('Kanjeevaram Pure Mulberry Silk Saree');

        $this->get('/shop?category=sarees')
            ->assertOk()
            ->assertSee('Kanjeevaram Pure Mulberry Silk Saree')
            ->assertDontSee('Handblock Bagru Mulmul Cotton');

        $this->get('/shop?q=Bagru')
            ->assertOk()
            ->assertSee('Handblock Bagru Mulmul Cotton')
            ->assertDontSee('Kanjeevaram Pure Mulberry Silk Saree');

        $this->get('/shop?fabric=Mulmul+Cotton&max_price=500')
            ->assertOk()
            ->assertSee('Handblock Bagru Mulmul Cotton')
            ->assertDontSee('Lucknowi Chikankari Mulmul Kurti');

        $this->get('/shop?sort=price_asc')
            ->assertOk();

        $this->get('/categories/kurtis')
            ->assertOk()
            ->assertSee('Lucknowi Chikankari Mulmul Kurti');
    }

    public function test_product_detail_page_displays_variants_specs_and_supports_bag_and_wishlist(): void
    {
        $product = Product::where('sku', 'SAR-KNJ-001')->with('variants')->firstOrFail();
        $variant = $product->variants->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($variant->color_name)
            ->assertSee('Product photo coming soon')
            ->assertSee('Mulberry Silk')
            ->assertSee('145 GSM');

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($variant->color_name);

        $customer = User::where('email', 'customer@textilestore.local')->firstOrFail();
        $this->actingAs($customer)
            ->post(route('wishlist.toggle', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_inactive_product_returns_not_found(): void
    {
        $product = Product::where('sku', 'SAR-KNJ-001')->firstOrFail();
        $product->update(['is_active' => false]);

        $this->get(route('products.show', $product))->assertNotFound();
    }
}
