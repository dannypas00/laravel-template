<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['name' => 'Test User', 'username' => 'testuser', 'email' => 'test@example.com', 'password' => 'test']);
    }
}
