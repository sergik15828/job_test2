<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Электроника',
            'Одежда',
            'Обувь',
            'Дом и сад',
            'Спорт и отдых',
            'Книги',
            'Игрушки',
            'Косметика',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
