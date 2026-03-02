<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;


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
        $category = Category::inRandomOrder()->first();

        return [
            'barcode' => fake()->ean13(),
            'product_name' => fake()->word(),
            'product_description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 0, 1000),
            'quantity' => fake()->numberBetween(20, 500),
            'category_id' => $category->id,
            'avrg_cost' => fake()->randomNumber() ,
            'tax' => fake()->numberBetween(2, 20),
            'profit_margin' => fake()->numberBetween(3, 40),
            'alert_threshold' => fake()->numberBetween(20, 300)
        ];
    }
}
