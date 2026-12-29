<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategoryPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_category_page_only_shows_available_products_from_that_category(): void
    {
        $category = Category::factory()->create([
            'name' => 'Kucing',
            'description' => 'Kebutuhan untuk kucing.',
        ]);
        $otherCategory = Category::factory()->create(['name' => 'Anjing']);
        Product::factory()->for($category)->create([
            'name' => 'Makanan Kucing',
            'slug' => 'makanan-kucing-category-page',
        ]);
        Product::factory()->for($otherCategory)->create([
            'name' => 'Makanan Anjing',
            'slug' => 'makanan-anjing-category-page',
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Produk Kucing nonaktif',
            'slug' => 'produk-kucing-nonaktif',
            'is_active' => false,
        ]);

        $response = $this->get(route('categories.show', ['category' => $category->slug]));

        $response->assertOk()
            ->assertSeeText('Kebutuhan untuk kucing.')
            ->assertSeeText('Makanan Kucing')
            ->assertDontSeeText('Makanan Anjing')
            ->assertDontSeeText('Produk Kucing nonaktif');
    }

    public function test_inactive_category_returns_not_found(): void
    {
        $category = Category::factory()->create([
            'slug' => 'kategori-nonaktif',
            'is_active' => false,
        ]);

        $this->get(route('categories.show', ['category' => $category->slug]))
            ->assertNotFound();
    }
}
