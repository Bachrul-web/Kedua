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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Kaling User',
            'email' => 'kaling@test.com',
            'role' => 'kaling',
            'password' => bcrypt('password'),
        ]);
        User::factory()->create([
            'name' => 'PKK User',
            'email' => 'pkk@test.com',
            'role' => 'pkk',
            'password' => bcrypt('password'),
        ]);
    }
}
