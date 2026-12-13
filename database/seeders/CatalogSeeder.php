<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat kategori
        $categories = [
            'Makanan' => 'makanan',
            'Minuman' => 'minuman',
            'Jamu' => 'jamu',
        ];

        foreach ($categories as $name => $slug) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => 'Kategori ' . $name]
            );
        }

        // Membuat tag
        $tagNames = [
            'Best Seller',
            'Produk Lokal',
            'Original',
            'Pedas',
            'Tradisional',
        ];

        foreach ($tagNames as $name) {
            Tag::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name]
            );
        }

        // Data produk UMKM
        $products = [
            ['Keripik Pisang Original', 'makanan', 15000],
            ['Keripik Pisang Cokelat', 'makanan', 18000],
            ['Keripik Pisang Keju', 'makanan', 18000],
            ['Keripik Singkong Balado', 'makanan', 12000],
            ['Keripik Singkong Pedas', 'makanan', 12000],
            ['Bakpia Kacang Hijau', 'makanan', 25000],
            ['Bakpia Cokelat', 'makanan', 28000],
            ['Bakpia Keju', 'makanan', 28000],
            ['Sale Pisang', 'makanan', 20000],
            ['Opak Singkong', 'makanan', 15000],
            ['Kopi Arabika Lokal', 'minuman', 45000],
            ['Kopi Robusta Lokal', 'minuman', 35000],
            ['Kopi Bubuk Gula Aren', 'minuman', 30000],
            ['Wedang Uwuh', 'minuman', 20000],
            ['Teh Rempah', 'minuman', 18000],
            ['Jamu Kunyit Asam', 'jamu', 15000],
            ['Jamu Beras Kencur', 'jamu', 15000],
            ['Jamu Temulawak', 'jamu', 17000],
            ['Jamu Jahe Merah', 'jamu', 18000],
            ['Jamu Sinom', 'jamu', 15000],
        ];

        foreach ($products as $index => $product) {
            [$name, $categorySlug, $price] = $product;

            $item = Item::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'category_id' => Category::where('slug', $categorySlug)->firstOrFail()->id,
                    'name' => $name,
                    'description' => 'Produk UMKM ' . $name . ' berkualitas dengan cita rasa khas lokal.',
                    'price' => $price,
                    'is_featured' => $index < 4,
                ]
            );

            $tag = Tag::where(
                'slug',
                \Illuminate\Support\Str::slug(
                    $index < 4 ? 'Best Seller' : 'Produk Lokal'
                )
            )->firstOrFail();

            $item->tags()->sync([$tag->id]);
        }
    }
}