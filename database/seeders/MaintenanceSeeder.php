<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetHistory;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // [nama aset, jenis, uraian, tgl rencana, tgl selesai, status, biaya, penyedia]
        $rows = [
            ['Kursi Fitting Room', 'corrective', 'Perbaikan kaki kursi yang patah', '2026-11-10', null, 'in_progress', null, 'Bengkel Mebel Mandiri'],
            ['Facial Steamer', 'preventive', 'Servis berkala dan pembersihan nozzle', '2026-11-20', null, 'scheduled', null, 'Teknisi Alat Beauty'],
            ['AC Split 1 PK', 'preventive', 'Cuci AC dan cek freon', '2026-09-15', '2026-09-15', 'completed', 350000, 'Servis AC Sejuk'],
            ['Printer Kantor', 'corrective', 'Ganti head printer', '2026-10-02', '2026-10-02', 'completed', 275000, 'Toko Komputer Jaya'],
            ['Komputer Kantor 01', 'preventive', 'Pembersihan perangkat dan pembaruan sistem', '2026-11-05', null, 'scheduled', null, null],
            ['Cermin Fitting Room', 'corrective', 'Pengencangan bingkai dan engsel', '2026-12-02', null, 'scheduled', null, null],
        ];

        foreach ($rows as [$assetName, $type, $description, $scheduled, $completed, $status, $cost, $vendor]) {
            $asset = Asset::where('name', $assetName)->firstOrFail();

            Maintenance::create([
                'asset_id' => $asset->id,
                'maintenance_type' => $type,
                'description' => $description,
                'scheduled_date' => $scheduled,
                'completed_date' => $completed,
                'status' => $status,
                'cost' => $cost,
                'vendor' => $vendor,
                'created_by' => $admin->id,
            ]);

            AssetHistory::create([
                'asset_id' => $asset->id,
                'user_id' => $admin->id,
                'event_type' => 'maintenance',
                'description' => "Perawatan dicatat: {$description}",
            ]);
        }
    }
}
