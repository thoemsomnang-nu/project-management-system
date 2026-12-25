<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoUsers = [
            ['name' => 'Admin User', 'email' => 'admin@example.com', 'role' => UserRole::Admin],
            ['name' => 'Project Manager', 'email' => 'pm@example.com', 'role' => UserRole::ProjectManager],
            ['name' => 'Product Owner', 'email' => 'po@example.com', 'role' => UserRole::ProductOwner],
            ['name' => 'Developer User', 'email' => 'dev@example.com', 'role' => UserRole::Developer],
            ['name' => 'QA User', 'email' => 'qa@example.com', 'role' => UserRole::Qa],
        ];

        foreach ($demoUsers as $demoUser) {
            User::query()->firstOrCreate(
                ['email' => $demoUser['email']],
                [
                    'name' => $demoUser['name'],
                    'email_verified_at' => now(),
                    'password' => 'password',
                    'role' => $demoUser['role'],
                    'is_active' => true,
                ],
            );
        }

        $this->call(ProjectSeeder::class);
    }
}
