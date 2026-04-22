<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаём 15 категорий, из них 5 — корневые
        Category::factory()
            ->count(15)
            ->create();

        // Дополнительно создаём несколько явно заданных категорий для наглядности
        Category::create([
            'name' => 'Смартфоны',
            'description' => 'Мобильные телефоны последних моделей',
            'parent_id' => 1, // предполагаем, что ID категории «Электроника» = 1
            'is_active' => true
        ]);
    }
}
