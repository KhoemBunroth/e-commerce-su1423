<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create admin user if it doesn't exist
        if (!User::where('email', 'admin@shopeasy.com')->exists()) {
            User::factory()->admin()->create();
            $this->command->info('Admin user created successfully!');
        } else {
            $this->command->info('Admin user already exists, skipping...');
        }

        // Create test customer if it doesn't exist
        if (!User::where('email', 'customer@shopeasy.com')->exists()) {
            User::factory()->create([
                'name' => 'Test Customer',
                'email' => 'customer@shopeasy.com',
                'role' => 'customer',
            ]);
            $this->command->info('Customer user created successfully!');
        } else {
            $this->command->info('Customer user already exists, skipping...');
        }

        // Create additional test users
        $testUsers = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ];

        foreach ($testUsers as $user) {
            if (!User::where('email', $user['email'])->exists()) {
                User::factory()->create([
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => 'customer',
                ]);
                $this->command->info("User {$user['name']} created successfully!");
            } else {
                $this->command->info("User {$user['name']} already exists, skipping...");
            }
        }

        // Create 2 more random customers
        User::factory()->count(2)->customer()->create();
        $this->command->info('2 additional customer users created successfully!');
    }
}