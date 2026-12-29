<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProductsPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_search_category_price_filters_and_price_sort_return_matching_products(): void
    {
        $category = Category::factory()->create(['name' => 'Kucing']);
        $otherCategory = Category::factory()->create(['name' => 'Anjing']);

        Product::factory()->for($category)->create([
            'name' => 'Cat food premium',
            'slug' => 'cat-food-premium',
            'price' => 90000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cat food basic',
            'slug' => 'cat-food-basic',
            'price' => 60000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cat food budget',
            'slug' => 'cat-food-budget',
            'price' => 20000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cat food deluxe',
            'slug' => 'cat-food-deluxe',
            'price' => 150000,
        ]);
        Product::factory()->for($otherCategory)->create([
            'name' => 'Cat food dog mix',
            'slug' => 'cat-food-dog-mix',
            'price' => 70000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cat food hidden',
            'slug' => 'cat-food-hidden',
            'price' => 70000,
            'is_active' => false,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Cat food sold out',
            'slug' => 'cat-food-sold-out',
            'stock' => 0,
        ]);

        $response = $this->get(route('products.index', [
            'q' => 'Cat food',
            'category' => $category->slug,
            'min_price' => 50000,
            'max_price' => 100000,
            'sort' => 'price_asc',
        ]));

        $response->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->pluck('slug')->all() === [
                'cat-food-basic',
                'cat-food-premium',
            ])
            ->assertSeeText('Cat food basic')
            ->assertDontSeeText('Cat food dog mix')
            ->assertDontSeeText('Cat food sold out');
    }

    public function test_product_listing_paginates_twelve_items_and_keeps_search_query(): void
    {
        $category = Category::factory()->create();

        foreach (range(1, 13) as $number) {
            Product::factory()->for($category)->create([
                'name' => \sprintf('Toy %02d', $number),
                'slug' => \sprintf('toy-%02d', $number),
            ]);
        }

        $firstPage = $this->get(route('products.index', ['q' => 'Toy']));
        $secondPage = $this->get(route('products.index', ['q' => 'Toy', 'page' => 2]));

        $firstPage->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->total() === 13
                && $products->perPage() === 12
                && $products->currentPage() === 1
                && $products->first()->slug === 'toy-13')
            ->assertSee('q=Toy', false);
        $secondPage->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->total() === 13
                && $products->count() === 1
                && $products->currentPage() === 2);
    }

    public function test_products_can_be_sorted_by_highest_price_first(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create([
            'name' => 'Affordable food',
            'slug' => 'affordable-food',
            'price' => 25000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Premium food',
            'slug' => 'premium-food',
            'price' => 125000,
        ]);

        $this->get(route('products.index', ['sort' => 'price_desc']))
            ->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->pluck('slug')->all() === [
                'premium-food',
                'affordable-food',
            ]);
    }

    public function test_unsupported_sort_parameter_is_rejected(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'slug' => 'product-before-invalid-sort',
        ]);

        $response = $this->get(route('products.index', [
            'sort' => 'price; DROP TABLE products',
        ]));

        $response->assertSessionHasErrors([
            'sort' => 'Urutan produk yang dipilih tidak tersedia.',
        ]);
        $this->assertModelExists($product);
    }

    public function test_inactive_category_cannot_be_used_as_a_catalog_filter(): void
    {
        $category = Category::factory()->create([
            'slug' => 'inactive-catalog-category',
            'is_active' => false,
        ]);

        $this->get(route('products.index', ['category' => $category->slug]))
            ->assertSessionHasErrors([
                'category' => 'Kategori yang dipilih tidak tersedia.',
            ]);
    }

    public function test_minimum_price_cannot_exceed_maximum_price(): void
    {
        $response = $this->get(route('products.index', [
            'min_price' => 200000,
            'max_price' => 100000,
        ]));

        $response->assertSessionHasErrors([
            'min_price' => 'Harga minimum tidak boleh melebihi harga maksimum.',
        ]);
    }
}
