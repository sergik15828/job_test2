<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->toArray();

        $products = [
            ['name' => 'iPhone 15 Pro', 'price' => 89999.00, 'category_id' => $categoryIds[0], 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Samsung Galaxy S24', 'price' => 74999.00, 'category_id' => $categoryIds[0], 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Наушники Sony WH-1000XM5', 'price' => 24999.00, 'category_id' => $categoryIds[0], 'in_stock' => true, 'rating' => 4.9],
            ['name' => 'Ноутбук Dell XPS 15', 'price' => 139990.00, 'category_id' => $categoryIds[0], 'in_stock' => false, 'rating' => 4.7],
            ['name' => 'Планшет iPad Air', 'price' => 59990.00, 'category_id' => $categoryIds[0], 'in_stock' => true, 'rating' => 4.5],

            ['name' => 'Футболка базовая белая', 'price' => 990.00, 'category_id' => $categoryIds[1], 'in_stock' => true, 'rating' => 4.2],
            ['name' => 'Джинсы Levi\'s 501', 'price' => 5990.00, 'category_id' => $categoryIds[1], 'in_stock' => true, 'rating' => 4.4],
            ['name' => 'Куртка зимняя пуховик', 'price' => 12990.00, 'category_id' => $categoryIds[1], 'in_stock' => false, 'rating' => 4.1],

            ['name' => 'Кроссовки Nike Air Max', 'price' => 8990.00, 'category_id' => $categoryIds[2], 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Ботинки Dr. Martens', 'price' => 14990.00, 'category_id' => $categoryIds[2], 'in_stock' => true, 'rating' => 4.8],

            ['name' => 'Робот-пылесос Xiaomi', 'price' => 29990.00, 'category_id' => $categoryIds[3], 'in_stock' => true, 'rating' => 4.3],
            ['name' => 'Кофемашина DeLonghi', 'price' => 45990.00, 'category_id' => $categoryIds[3], 'in_stock' => true, 'rating' => 4.7],

            ['name' => 'Велосипед горный Trek', 'price' => 54990.00, 'category_id' => $categoryIds[4], 'in_stock' => false, 'rating' => 4.9],
            ['name' => 'Гантели 10 кг набор', 'price' => 2990.00, 'category_id' => $categoryIds[4], 'in_stock' => true, 'rating' => 4.0],
            ['name' => 'Коврик для йоги', 'price' => 1490.00, 'category_id' => $categoryIds[4], 'in_stock' => true, 'rating' => 3.9],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // доп. товары через фабрику
        Product::factory(50)->recycle(Category::all())->create();
    }
}
