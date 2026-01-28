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

        User::create([
            'nim' => '2405181095',
            'full_name' => 'DUMMY',
            'birth_date' => '31-03-2006',
            'token' => 'token'
        ]);

        User::create([
            'nim' => '2405181085',
            'full_name' => 'Rafli Al Ghifari Nasution',
            'birth_date' => '31-03-2006',
        ]);

        User::create([
            'nim' => '2505181110',
            'full_name' => 'Najwa Sahira',
            'birth_date' => '25-10-2007',
        ]);
    }
}
