<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->numberBetween(100, 10000) / 100, // 1.00–100.00
            'category_id' => rand(1, 15),
            'in_stock' => $this->faker->boolean(80), // 80 % товаров в наличии
            'rating' => $this->faker->randomFloat(2, 0, 5), // рейтинг 0.00–5.00
        ];
    }
}
