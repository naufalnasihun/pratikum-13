<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check agar bisa truncate tabel dengan aman
        Schema::disableForeignKeyConstraints();
        
        // Bersihkan data lama
        Category::truncate();
        Product::truncate();
        Tag::truncate();
        DB::table('product_tag')->truncate();

        Schema::enableForeignKeyConstraints();

        // CATEGORY
        for ($i = 1; $i <= 5; $i++) {
            Category::create([
                'name' => 'Category ' . $i,
                'description' => 'Description for Category ' . $i
            ]);
        }

        // PRODUCT
        for ($i = 1; $i <= 20; $i++) {
            Product::create([
                'name' => 'Product ' . $i,
                'description' => 'Description for Product ' . $i,
                'price' => rand(10000, 500000),
                'stock' => rand(1, 100),
                'category_id' => rand(1, 5),
                'is_active' => true
            ]);
        }

        // TAG
        for ($i = 1; $i <= 10; $i++) {
            Tag::create([
                'name' => 'Tag ' . $i
            ]);
        }

        // RELASI PRODUCT - TAG
        $products = Product::all();
        $tags = Tag::all();

        foreach ($products as $product) {
            $product->tags()->attach(
                $tags->random(3)->pluck('id')->toArray()
            );
        }
    }
}