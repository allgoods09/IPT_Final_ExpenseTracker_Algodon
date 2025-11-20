<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\User;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        Account::factory()->count(2)->create([
            'user_id' => $user->id,
        ]);
    }
}
