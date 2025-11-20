<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expense;
use App\Models\User;
use App\Models\Category;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $categories = Category::all();

        if (!$user || $categories->isEmpty()) return;

        // If factories create users/categories, you can attach with existing IDs:
        Expense::factory()->count(20)->create([
            'user_id' => $user->id,
            'category_id' => $categories->random()->id,
        ]);
    }
}
