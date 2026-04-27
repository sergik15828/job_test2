<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => $this->faker->words(3, true),
            'price'       => $this->faker->randomFloat(2, 10, 9999),
            'category_id' => Category::factory(),
            'in_stock'    => $this->faker->boolean(75),
            'rating'      => $this->faker->randomFloat(1, 0, 5),
        ];
    }
}
