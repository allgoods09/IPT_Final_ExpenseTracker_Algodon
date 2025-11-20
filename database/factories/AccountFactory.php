<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccountFactory extends Factory
{
    protected $model = Account::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'currency' => 'PHP',
            'balance' => $this->faker->randomFloat(2, 100, 5000),
            'budget' => $this->faker->randomFloat(2, 500, 10000),
            'notes' => $this->faker->sentence(),
        ];
    }
}
