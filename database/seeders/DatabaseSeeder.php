<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Category::create([
            'id' => 1,
            'name' => 'Electronics'
        ]);

        Category::create([
            'id' => 2,
            'name' => 'Books'
        ]);

        Product::create([
            'name' => 'Laptop',
            'price' => 1500,
            'stock' => 10,
            'category_id' => 1,
            'description' => 'A high-performance laptop suitable for all your computing needs'
        ]);

         Product::create([
            'name' => 'Novel Book',
            'price' => 800,
            'stock' => 25,
            'category_id' => 2,
            'description' => 'A latest model smartphone with cutting-edge features'
        ]);
    }
}
