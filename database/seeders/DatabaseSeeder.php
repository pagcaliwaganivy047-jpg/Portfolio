<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@example.com'],
            [
                'name' => 'Ibyang',
                'password' => bcrypt('password'),
                'is_owner' => true,
                'email_verified_at' => now(),
            ]
        );
        $this->call(ProjectSeeder::class);
        
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Visitor',
                'password' => bcrypt('password'),
                'is_owner' => false,
                'email_verified_at' => now(),
            ]
        );

        
    }
}
