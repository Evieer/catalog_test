<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Электроника', 'description' => 'Гаджеты, компьютеры, телефоны и аксессуары'],
            ['name' => 'Одежда', 'description' => 'Мужская, женская и детская одежда'],
            ['name' => 'Книги', 'description' => 'Художественная, учебная и научная литература'],
            ['name' => 'Спорт', 'description' => 'Товары для спорта и активного отдыха'],
            ['name' => 'Товары для дома', 'description' => 'Мебель, декор и бытовая техника'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
