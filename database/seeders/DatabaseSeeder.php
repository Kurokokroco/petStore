<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);

        $categoryData = [
            ['name' => 'Anjing', 'slug' => 'anjing', 'description' => 'Makanan dan perlengkapan untuk anjing.'],
            ['name' => 'Kucing', 'slug' => 'kucing', 'description' => 'Makanan dan perlengkapan untuk kucing.'],
            ['name' => 'Burung', 'slug' => 'burung', 'description' => 'Pakan dan perlengkapan untuk burung.'],
            ['name' => 'Ikan', 'slug' => 'ikan', 'description' => 'Pakan dan perlengkapan untuk ikan.'],
            ['name' => 'Hewan Kecil', 'slug' => 'hewan-kecil', 'description' => 'Kebutuhan untuk hamster dan hewan kecil lainnya.'],
        ];

        $categories = [];

        foreach ($categoryData as $attributes) {
            $categories[$attributes['slug']] = Category::query()->firstOrCreate(
                ['slug' => $attributes['slug']],
                $attributes,
            );
        }

        $productData = [
            ['category' => 'anjing', 'name' => 'Makanan Anjing Premium 2 kg', 'slug' => 'makanan-anjing-premium-2-kg', 'description' => 'Makanan lengkap untuk anjing dewasa.', 'price' => 185000, 'stock' => 30, 'is_featured' => true],
            ['category' => 'anjing', 'name' => 'Kalung Anjing Adjustable', 'slug' => 'kalung-anjing-adjustable', 'description' => 'Kalung nyaman dengan ukuran yang dapat disesuaikan.', 'price' => 45000, 'stock' => 24, 'is_featured' => false],
            ['category' => 'kucing', 'name' => 'Makanan Kucing Dewasa 1 kg', 'slug' => 'makanan-kucing-dewasa-1-kg', 'description' => 'Nutrisi harian untuk kucing dewasa.', 'price' => 79000, 'stock' => 35, 'is_featured' => true],
            ['category' => 'kucing', 'name' => 'Pasir Kucing Natural 10 L', 'slug' => 'pasir-kucing-natural-10-l', 'description' => 'Pasir penyerap dengan aroma yang lembut.', 'price' => 68000, 'stock' => 20, 'is_featured' => false],
            ['category' => 'burung', 'name' => 'Pakan Burung Harian 500 g', 'slug' => 'pakan-burung-harian-500-g', 'description' => 'Campuran pakan untuk kebutuhan harian burung.', 'price' => 25000, 'stock' => 40, 'is_featured' => false],
            ['category' => 'ikan', 'name' => 'Pakan Ikan Tropis 100 g', 'slug' => 'pakan-ikan-tropis-100-g', 'description' => 'Pakan untuk ikan hias air tawar.', 'price' => 18000, 'stock' => 45, 'is_featured' => false],
            ['category' => 'hewan-kecil', 'name' => 'Alas Kandang Hamster 400 g', 'slug' => 'alas-kandang-hamster-400-g', 'description' => 'Alas kandang yang lembut untuk hewan kecil.', 'price' => 35000, 'stock' => 18, 'is_featured' => false],
        ];

        foreach ($productData as $attributes) {
            $category = $categories[$attributes['category']];
            unset($attributes['category']);

            Product::query()->firstOrCreate(
                ['slug' => $attributes['slug']],
                ['category_id' => $category->id, ...$attributes],
            );
        }
    }
}
