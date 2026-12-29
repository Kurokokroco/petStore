<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProductDetailsPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_active_product_detail_shows_purchase_information(): void
    {
        $category = Category::factory()->create(['name' => 'Kucing']);
        $product = Product::factory()->for($category)->create([
            'name' => 'Makanan Kucing Premium',
            'slug' => 'makanan-kucing-premium-detail',
            'description' => 'Nutrisi lengkap untuk kucing dewasa.',
            'price' => 85000,
            'stock' => 12,
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('products.show', ['product' => $product->slug]))
            ->assertOk()
            ->assertSeeText('Makanan Kucing Premium')
            ->assertSeeText('Nutrisi lengkap untuk kucing dewasa.')
            ->assertSeeText('Rp85.000')
            ->assertSeeText('Kucing')
            ->assertSeeText('12 stok')
            ->assertSeeText('Jumlah')
            ->assertSeeText('Tambah ke keranjang');
    }

    public function test_product_name_and_description_are_escaped_in_detail_page(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'name' => 'Snack <script>alert("name")</script>',
            'slug' => 'snack-escaped-product',
            'description' => 'Deskripsi <script>alert("description")</script>',
        ]);

        $this->get(route('products.show', ['product' => $product->slug]))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(', false);
    }

    public function test_active_product_detail_shows_out_of_stock_state(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'slug' => 'out-of-stock-product-detail',
            'stock' => 0,
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('products.show', ['product' => $product->slug]));

        $response->assertOk()
            ->assertSeeText('Stok habis')
            ->assertSee('id="productQuantity"', false)
            ->assertSee('max="1"', false);
        $this->assertMatchesRegularExpression(
            '/<input\b(?=[^>]*\bid="productQuantity")(?=[^>]*\bdisabled(?:\s|>))[^>]*>/',
            $response->getContent(),
        );
    }

    public function test_inactive_product_detail_returns_not_found(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'slug' => 'produk-detail-nonaktif',
            'is_active' => false,
        ]);

        $this->get(route('products.show', ['product' => $product->slug]))
            ->assertNotFound();
    }
}
