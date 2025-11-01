<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ComponentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('component')->insert([
            [
                'id_at' => 1,
                'category' => 'Hydraulic',
                'component' => 'Hydraulic Pump',
                'manufacturer' => 'HydroTech Ltd.',
                'ac_type' => 'All Type',
                'part_number' => 'HLX001',
                'serial_number' => 'HLX001-0001',
                'status' => 'out',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_at' => 2,
                'category' => 'Electrical',
                'component' => 'Voltage Regulator',
                'manufacturer' => 'ElectroMax',
                'ac_type' => 'All Type',
                'part_number' => 'EMX102',
                'serial_number' => 'EMX102-001',
                'status' => 'in',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_at' => 3,
                'category' => 'Mechanical',
                'component' => 'Gearbox',
                'manufacturer' => 'MechaCorp',
                'ac_type' => 'All Type',
                'part_number' => 'MCG500',
                'serial_number' => 'MCG500-1001',
                'status' => 'out',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_at' => 4,
                'category' => 'Pneumatic',
                'component' => 'Air Cylinder',
                'manufacturer' => 'PneuWorks',
                'ac_type' => 'All Type',
                'part_number' => 'PWC200',
                'serial_number' => 'PWC200-0100',
                'status' => 'in',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_at' => 5,
                'category' => 'Hydraulic',
                'component' => 'Hydraulic Valve',
                'manufacturer' => 'HydroFlow Inc.',
                'ac_type' => 'All Type',
                'part_number' => 'HFV330',
                'serial_number' => 'HFV330-0002',
                'status' => 'in',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
