<?php

namespace Database\Seeders;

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
        $admin = User::updateOrCreate(
            ['email' => 'admin@orilove.test'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'role' => 'admin',
            ],
        );
        $admin->assignRole('Super Admin');

        User::updateOrCreate(
            ['email' => 'user@orilove.test'],
            [
                'name' => 'User',
                'password' => 'password',
                'role' => 'user',
            ],
        );

        $this->call(DemoDataSeeder::class);
        $this->call(ArticleSeeder::class);
    }
}
