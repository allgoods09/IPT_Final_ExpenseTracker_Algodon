<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['Food', 'Bills', 'Transportation', 'Shopping']),
            'description' => $this->faker->sentence(),
            'color' => $this->faker->safeColorName(),
        ];
    }
}
