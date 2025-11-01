<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('log')->insert([
            [
                'id_user' => 1,
                'id_component' => 1,
                'component' => 'Hydraulic Pump',
                'part_number' => 10001,
                'serial_number' => 50001,
                'category' => 'Hydraulic',
                'stock' => '10',
                'in_out' => 'IN',
                'from_to' => 'Warehouse A',
                'quantity' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 2,
                'id_component' => 2,
                'component' => 'Fuel Valve',
                'part_number' => 10002,
                'serial_number' => 50002,
                'category' => 'Fuel System',
                'stock' => '7',
                'in_out' => 'OUT',
                'from_to' => 'Hangar B',
                'quantity' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 3,
                'id_component' => 3,
                'component' => 'Brake Disc',
                'part_number' => 10003,
                'serial_number' => 50003,
                'category' => 'Brake System',
                'stock' => '12',
                'in_out' => 'IN',
                'from_to' => 'Supplier C',
                'quantity' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 4,
                'id_component' => 4,
                'component' => 'Landing Gear',
                'part_number' => 10004,
                'serial_number' => 50004,
                'category' => 'Landing System',
                'stock' => '2',
                'in_out' => 'OUT',
                'from_to' => 'Aircraft Z',
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 5,
                'id_component' => 5,
                'component' => 'Radar Unit',
                'part_number' => 10005,
                'serial_number' => 50005,
                'category' => 'Avionics',
                'stock' => '6',
                'in_out' => 'IN',
                'from_to' => 'Central Depot',
                'quantity' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
