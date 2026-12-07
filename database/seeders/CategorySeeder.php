<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Furnitur',
            'Display & Fixture',
            'Peralatan Beauty',
            'Elektronik',
            'Peralatan Kantor',
            'Keamanan & Utilitas',
        ];

        foreach ($names as $name) {
            Category::create(['name' => $name]);
        }
    }
}
