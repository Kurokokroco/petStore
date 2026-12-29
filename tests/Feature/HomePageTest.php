<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_renders_store_sections_and_only_active_products(): void
    {
        $category = Category::factory()->create(['name' => 'Kucing']);
        Product::factory()->for($category)->create([
            'name' => 'Makanan Kucing Pilihan',
            'is_active' => true,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Produk Tersembunyi',
            'is_active' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText('Semua yang mereka butuhkan')
            ->assertSeeText('Kebutuhan untuk setiap paw')
            ->assertSeeText('Temukan yang terbaru')
            ->assertSeeText('Pilihan yang paling disayang')
            ->assertSeeText('Makanan Kucing Pilihan')
            ->assertDontSeeText('Produk Tersembunyi')
            ->assertSee('images/pet-hero.svg')
            ->assertSee('images/product-placeholder.svg');
    }
}
