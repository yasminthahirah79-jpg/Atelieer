<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Category;
use App\Models\MaintenanceRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Pengguna demo (kata sandi: password) ----------
        $admin = User::create(['name' => 'Admin ATELIER', 'email' => 'admin@atelier.test', 'password' => 'password', 'role' => 'admin', 'phone' => '081200000001']);
        $manager = User::create(['name' => 'Manager ATELIER', 'email' => 'manager@atelier.test', 'password' => 'password', 'role' => 'manager', 'phone' => '081200000002']);
        $staff1 = User::create(['name' => 'Staff Rias', 'email' => 'staff@atelier.test', 'password' => 'password', 'role' => 'staff', 'phone' => '081200000003']);
        $staff2 = User::create(['name' => 'Staff Busana', 'email' => 'staff2@atelier.test', 'password' => 'password', 'role' => 'staff', 'phone' => '081200000004']);

        // ---------- Kategori ----------
        $cats = [];
        foreach ([
            'Beauty Equipment' => 'Peralatan perawatan kecantikan seperti hair dryer dan facial steamer.',
            'Makeup Tools' => 'Perlengkapan tata rias: kursi rias, brush set, cermin.',
            'Fashion Equipment' => 'Peralatan busana: mesin jahit, manekin, garment steamer.',
            'Photography Equipment' => 'Peralatan fotografi: kamera, tripod, ring light.',
            'Studio Furniture' => 'Perabot studio: meja, lemari, rak pakaian.',
        ] as $name => $desc) {
            $cats[$name] = Category::create(['name' => $name, 'description' => $desc]);
        }

        // ---------- Aset ----------
        $rows = [
            ['Hair Dryer Professional', 'Beauty Equipment', 6, 'Ruang Salon A', 'baik', '2025-02-10', 850000],
            ['Facial Steamer', 'Beauty Equipment', 3, 'Ruang Salon A', 'baik', '2025-03-05', 1250000],
            ['Makeup Lamp LED', 'Beauty Equipment', 4, 'Ruang Rias', 'baik', '2025-03-18', 640000],
            ['Makeup Chair', 'Makeup Tools', 5, 'Ruang Rias', 'baik', '2024-11-20', 2100000],
            ['Brush Set Premium', 'Makeup Tools', 12, 'Laci Rias 1', 'baik', '2025-06-02', 780000],
            ['Mirror Hollywood', 'Makeup Tools', 4, 'Ruang Rias', 'rusak_ringan', '2024-12-12', 1450000],
            ['Mesin Jahit Industri', 'Fashion Equipment', 3, 'Workshop Busana', 'baik', '2024-08-15', 4800000],
            ['Mannequin Full Body', 'Fashion Equipment', 6, 'Showroom', 'baik', '2025-01-22', 1900000],
            ['Garment Steamer', 'Fashion Equipment', 2, 'Workshop Busana', 'baik', '2025-04-09', 1350000],
            ['Kamera Mirrorless', 'Photography Equipment', 2, 'Studio Foto', 'baik', '2025-05-30', 18500000],
            ['Tripod Carbon', 'Photography Equipment', 3, 'Studio Foto', 'baik', '2025-05-30', 1650000],
            ['Ring Light 18 inci', 'Photography Equipment', 4, 'Studio Foto', 'baik', '2025-07-14', 720000],
            ['Meja Kerja Kayu', 'Studio Furniture', 4, 'Workshop Busana', 'baik', '2024-06-01', 1750000],
            ['Lemari Penyimpanan Kain', 'Studio Furniture', 2, 'Gudang', 'rusak_ringan', '2024-06-01', 2900000],
            ['Clothing Rack Rolling', 'Studio Furniture', 8, 'Showroom', 'baik', '2025-02-26', 560000],
        ];

        $assets = [];
        foreach ($rows as $i => [$name, $cat, $qty, $loc, $cond, $date, $price]) {
            $assets[$name] = Asset::create([
                'code' => 'AST-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'name' => $name,
                'category_id' => $cats[$cat]->id,
                'description' => "{$name} untuk kebutuhan operasional studio ATELIER.",
                'quantity' => $qty,
                'location' => $loc,
                'asset_condition' => $cond,
                'purchase_date' => $date,
                'purchase_price' => $price,
                'status' => 'available',
            ]);
        }

        // ---------- Peminjaman ----------
        AssetLoan::create(['asset_id' => $assets['Kamera Mirrorless']->id, 'user_id' => $staff1->id, 'quantity' => 1, 'loan_date' => now()->subDays(3), 'due_date' => now()->addDays(2), 'status' => 'borrowed', 'purpose' => 'Sesi foto lookbook koleksi baru', 'approved_by' => $admin->id, 'approved_at' => now()->subDays(3)]);
        AssetLoan::create(['asset_id' => $assets['Ring Light 18 inci']->id, 'user_id' => $staff2->id, 'quantity' => 2, 'loan_date' => now()->subDays(9), 'due_date' => now()->subDays(2), 'status' => 'borrowed', 'purpose' => 'Konten media sosial', 'approved_by' => $admin->id, 'approved_at' => now()->subDays(9)]);
        AssetLoan::create(['asset_id' => $assets['Brush Set Premium']->id, 'user_id' => $staff1->id, 'quantity' => 3, 'loan_date' => now()->subDays(20), 'due_date' => now()->subDays(15), 'returned_at' => now()->subDays(15), 'status' => 'returned', 'return_condition' => 'baik', 'purpose' => 'Rias pengantin', 'approved_by' => $admin->id, 'approved_at' => now()->subDays(20)]);
        AssetLoan::create(['asset_id' => $assets['Mannequin Full Body']->id, 'user_id' => $staff2->id, 'quantity' => 2, 'loan_date' => now()->addDay(), 'due_date' => now()->addDays(5), 'status' => 'pending', 'purpose' => 'Pameran busana kampus']);
        AssetLoan::create(['asset_id' => $assets['Tripod Carbon']->id, 'user_id' => $staff1->id, 'quantity' => 1, 'loan_date' => now()->subDays(40), 'due_date' => now()->subDays(35), 'returned_at' => now()->subDays(35), 'status' => 'returned', 'return_condition' => 'baik', 'purpose' => 'Foto produk', 'approved_by' => $admin->id, 'approved_at' => now()->subDays(40)]);

        // ---------- Pemeliharaan ----------
        $assets['Facial Steamer']->update(['status' => 'maintenance']);
        MaintenanceRecord::create(['asset_id' => $assets['Facial Steamer']->id, 'type' => 'korektif', 'description' => 'Uap tidak keluar optimal, pembersihan nozzle dan penggantian heater.', 'start_date' => now()->subDays(2), 'cost' => 250000, 'technician' => 'Teknisi Rekanan', 'status' => 'in_progress', 'created_by' => $admin->id]);
        MaintenanceRecord::create(['asset_id' => $assets['Mesin Jahit Industri']->id, 'type' => 'preventif', 'description' => 'Servis berkala dan pelumasan mesin.', 'start_date' => now()->subDays(30), 'end_date' => now()->subDays(29), 'cost' => 150000, 'technician' => 'Teknisi Internal', 'status' => 'completed', 'created_by' => $admin->id]);

        // ---------- Aktivitas awal ----------
        foreach ([
            [$admin, 'asset', 'Menambahkan 15 aset awal studio'],
            [$staff1, 'loan', 'Mengajukan peminjaman Kamera Mirrorless (1 unit)'],
            [$admin, 'loan', 'Menyetujui peminjaman Kamera Mirrorless oleh Staff Rias'],
            [$admin, 'maintenance', 'Memulai pemeliharaan Facial Steamer'],
            [$staff2, 'loan', 'Mengajukan peminjaman Mannequin Full Body (2 unit)'],
        ] as [$u, $action, $desc]) {
            ActivityLog::record($action, $desc, $u->id);
        }
    }
}
