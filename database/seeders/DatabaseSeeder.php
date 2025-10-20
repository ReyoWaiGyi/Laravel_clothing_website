<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Don't create categories - use existing ones from database
        // Your existing categories: t-shirt, outwear, denim, accessories, footwear

        // Create 20 clothing products using existing categories
        Product::factory()->count(20)->create([
            'category_id' => function() {
                return Category::inRandomOrder()->first()->id;
            }
        ]);

        echo "Created 20 clothing products using your existing categories!\n";
    }
}
