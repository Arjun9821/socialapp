<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => 'password', // will be hashed by mutator
                'role' => 'admin'
            ]
        );

        // demo users
        User::factory()->count(8)->create();
    }
}
