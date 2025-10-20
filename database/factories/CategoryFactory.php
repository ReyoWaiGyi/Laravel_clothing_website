<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $clothingCategories = [
            'T-Shirt',
            'Outwear',
            'Denim',
            'Accessories',
            'Footwear'
        ];

        $name = $this->faker->randomElement($clothingCategories);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'description' => 'Discover our collection of stylish ' . strtolower($name) . ' for all occasions.',
        ];
    }
}
