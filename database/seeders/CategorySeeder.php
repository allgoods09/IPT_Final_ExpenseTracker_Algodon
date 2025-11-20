<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Food', 'color' => 'red', 'description' => null],
            ['name' => 'Bills', 'color' => 'blue', 'description' => null],
            ['name' => 'Transportation', 'color' => 'green', 'description' => null],
            ['name' => 'Shopping', 'color' => 'yellow', 'description' => null],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
