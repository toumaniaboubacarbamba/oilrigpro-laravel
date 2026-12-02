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
        User::firstOrCreate(
            ['email' => 'admin@ces-ci.com'],
            ['name' => 'Admin', 'password' => 'ChangeMe123!'],
        );

        $this->call([
            ProjectSeeder::class,
            ContentSeeder::class,
        ]);
    }
}
