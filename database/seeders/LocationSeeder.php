<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Lantai Butik Fashion',
            'Fitting Room',
            'Kasir',
            'Studio Beauty',
            'Ruang Treatment',
            'Area Depan',
            'Kantor',
            'Gudang',
        ];

        foreach ($names as $name) {
            Location::create(['name' => $name]);
        }
    }
}
