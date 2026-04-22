<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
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
        $names = [
            'Электроника', 'Одежда', 'Книги', 'Спорт', 'Дом и сад',
            'Красота и здоровье', 'Игрушки', 'Автотовары', 'Продукты', 'Канцелярия'
        ];

        return [
            'name' => $this->faker->randomElement($names),
            'description' => $this->faker->sentence(10),
            'parent_id' => rand(0, 3) > 2 ? null : rand(1, 5), // 30 % шанс быть корневой категорией
            'is_active' => true,
        ];
    }
}
