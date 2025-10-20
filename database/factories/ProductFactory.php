<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Clothing products organized by category
        $clothingProducts = [
            't-shirt' => [
                'Classic Cotton T-Shirt',
                'Vintage Graphic Tee',
                'V-Neck Basic Tee',
                'Striped Long Sleeve',
                'Oversized Crop Top',
                'Fitted Tank Top',
                'Polo Shirt',
                'Henley Shirt'
            ],
            'outwear' => [
                'Denim Jacket',
                'Leather Bomber Jacket',
                'Hooded Sweatshirt',
                'Zip-Up Hoodie',
                'Winter Parka',
                'Trench Coat',
                'Cardigan Sweater',
                'Blazer Jacket'
            ],
            'denim' => [
                'Skinny Jeans',
                'Straight Leg Jeans',
                'High-Waisted Jeans',
                'Ripped Denim',
                'Denim Shorts',
                'Wide Leg Jeans',
                'Mom Jeans',
                'Bootcut Jeans'
            ],
            'accessories' => [
                'Leather Belt',
                'Canvas Backpack',
                'Baseball Cap',
                'Knit Beanie',
                'Silk Scarf',
                'Crossbody Bag',
                'Sunglasses',
                'Wrist Watch'
            ],
            'footwear' => [
                'White Sneakers',
                'Running Shoes',
                'Ankle Boots',
                'High-Top Sneakers',
                'Sandals',
                'Dress Shoes',
                'Combat Boots',
                'Slip-On Shoes'
            ]
        ];

        $fashionBrands = [
            'Urban Style', 'Fashion Forward', 'Trendy Threads', 'Classic Wear',
            'Street Style', 'Modern Look', 'Elite Fashion', 'Casual Chic',
            'Premium Threads', 'Style Hub'
        ];

        $clothingColors = [
            'Black', 'White', 'Navy Blue', 'Gray', 'Burgundy', 'Forest Green',
            'Beige', 'Olive', 'Charcoal', 'Cream', 'Rust', 'Dusty Pink'
        ];

        $clothingSizes = [
            'XS', 'S', 'M', 'L', 'XL', 'XXL'
        ];

        // Available images in your public/images/products folder
        $images = [
            '1760056866_batman.jpg',
            '1760057109_superman.jpg',
            '1760408605_Screenshot 2025-10-14 085310.png',
            '1760408726_Screenshot 2025-10-14 085428.png',
            '1760409033_Screenshot 2025-10-14 085924.png',
            '1760409118_Screenshot 2025-10-14 090112.png',
            '1760409195_Screenshot 2025-10-14 090229.png'
        ];

        // Get a random category type and corresponding products
        $categoryTypes = array_keys($clothingProducts);
        $randomCategoryType = $this->faker->randomElement($categoryTypes);
        $name = $this->faker->randomElement($clothingProducts[$randomCategoryType]);

        return [
            'category_id' => function() {
                // This will be set by the seeder to use existing categories
                return Category::inRandomOrder()->first()->id;
            },
            'name' => $name,
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 10000),
            'description' => $this->faker->paragraphs(2, true) . ' Perfect for casual and formal occasions. Made with high-quality materials for comfort and durability.',
            'price' => $this->faker->randomFloat(2, 15.99, 199.99), // More realistic clothing prices
            'stock' => $this->faker->numberBetween(5, 50), // Reasonable clothing stock
            'image' => $this->faker->randomElement($images),
            'brand' => $this->faker->randomElement($fashionBrands),
            'size' => $this->faker->randomElement($clothingSizes),
            'color' => $this->faker->randomElement($clothingColors),
            'is_active' => $this->faker->boolean(95), // 95% chance of being active
        ];
    }
}
