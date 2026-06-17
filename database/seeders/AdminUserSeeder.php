<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@absensi.com'],
            [
                'name'        => 'Administrator',
                'password'    => Hash::make('password'),
                'role'        => 'admin',
                'is_active'   => true,
                'employee_id' => 'ADMIN001',
                'phone'       => '081234567890',
            ]
        );
    }
}
