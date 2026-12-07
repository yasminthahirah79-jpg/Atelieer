<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            ['name' => 'Fashion', 'code' => 'FSH', 'is_shared' => false, 'description' => 'Aset operasional divisi Fashion.'],
            ['name' => 'Beauty', 'code' => 'BTY', 'is_shared' => false, 'description' => 'Aset operasional divisi Beauty.'],
            ['name' => 'Shared', 'code' => 'SHR', 'is_shared' => true, 'description' => 'Aset bersama yang dipakai kedua divisi.'],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }
    }
}
