<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Clinic;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'name_ar' => 'المدير',
                'name_en' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('admin'),
                'postion_ar' => 'مدير العيادة',
                'postion_en' => 'Clinic Manager',
                'role' => 'admin',
            ]
        );
        Clinic::query()->firstOrCreate(
            ['name_en' => 'Life Clinic'],
            [
                'name_ar' => 'مركز لايف',
                'phones' => [],
                'email' => 'info@lifecliniceg.com',
                'hours_ar' => '٠٤:٠٠ م - ١٠:٠٠ م',
                'hours_en' => '04:00 PM - 10:00 PM',
            ]
        );
        $this->call(MenuItemSeeder::class);
    }
}
