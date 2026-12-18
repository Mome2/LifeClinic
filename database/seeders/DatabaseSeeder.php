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
            'name_ar' => 'المدير',
            'name_en' => 'Admin',
            'username' => 'admin',
            'password' => bcrypt('admin'),
            'postion_ar' => 'مدير العيادة',
            'postion_en' => 'Clinic Manager',
            'role' => 'admin',
        ]);
    }
}
