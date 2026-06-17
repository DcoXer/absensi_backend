<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeLocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('office_locations')->insertOrIgnore([
            'name'           => 'Kantor Pusat',
            'latitude'       => -6.2088,
            'longitude'      => 106.8456,
            'radius_meters'  => 500,
            'is_active'      => true,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
