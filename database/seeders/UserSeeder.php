<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun DEMO. Password "password" hanya untuk pengembangan dan demo.
     * Jangan dipakai apa adanya di server publik.
     */
    public function run(): void
    {
        $divisions = Division::pluck('id', 'code');

        $users = [
            ['Admin ATELIER', 'admin@atelier.test', 'admin', null],
            ['Staff Fashion', 'staff.fashion@atelier.test', 'staff', $divisions['FSH']],
            ['Staff Beauty', 'staff.beauty@atelier.test', 'staff', $divisions['BTY']],
            ['Staff Shared', 'staff.shared@atelier.test', 'staff', $divisions['SHR']],
        ];

        foreach ($users as [$name, $email, $role, $divisionId]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password', // di-hash otomatis oleh cast 'hashed' pada model User
                'role' => $role,
                'division_id' => $divisionId,
                'is_active' => true,
            ]);
        }
    }
}
