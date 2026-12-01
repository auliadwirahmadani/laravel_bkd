<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $password = Hash::make('password');

        $roles = [
            'admin' => 1,
            'operator' => 5,
            'user' => 20,
        ];

        foreach ($roles as $role => $total) {
            for ($i = 0; $i < $total; $i++) {
                User::create([
                    'name' => $faker->name(),
                    'email' => $faker->unique()->safeEmail(),
                    'password' => $password,
                    'role' => $role,
                    'is_active' => true,
                    'last_login_at' => null,
                ]);
            }
        }
    }
}
