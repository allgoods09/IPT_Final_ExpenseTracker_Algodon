<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'method' => $this->faker->randomElement(['cash', 'bank', 'creditcard']),
            'receipt' => null,
            'date' => $this->faker->date(),
            'note' => $this->faker->sentence(),
        ];
    }
}
