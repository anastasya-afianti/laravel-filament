<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'product 1',
                'price' => 5000,
                'description' => 'Switch brown, keycaps PBT.',
                
            ],
            [
                'name' => 'product 2',
                'price' => 15000,
                'description' => '2.4GHz + Bluetooth, 1600 DPI.',
               
            ],
            [
                'name' => 'product 3',
                'price' => 1000,
                'description' => 'IPS, 75Hz, bezel tipis.',
                
            ],
        ]);
    }
}
