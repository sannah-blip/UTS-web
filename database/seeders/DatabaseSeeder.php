<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\StudentSeeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed demo data
        $email = 'test@example.com';
        $password = bcrypt('password');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Test User',
                'email' => $email,
                'password' => $password,
            ]
        );

        $this->call(StudentSeeder::class);
    }
}

