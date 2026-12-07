<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetHistory;
use App\Models\Category;
use App\Models\Division;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $divisions = Division::pluck('id', 'code');
        $categories = Category::pluck('id', 'name');
        $locations = Location::pluck('id', 'name');
        $counters = [];

        foreach ($this->data() as [$name, $category, $div, $location, $date, $price, $condition, $status, $brand]) {
            $counters[$div] = ($counters[$div] ?? 0) + 1;

            $asset = Asset::create([
                'asset_code' => sprintf('ATL-%s-%04d', $div, $counters[$div]),
                'name' => $name,
                'category_id' => $categories[$category],
                'division_id' => $divisions[$div],
                'location_id' => $locations[$location],
                'brand' => $brand,
                'purchase_date' => $date,
                'purchase_price' => $price,
                'asset_condition' => $condition,
                'status' => $status,
                'created_by' => $admin->id,
            ]);

            AssetHistory::create([
                'asset_id' => $asset->id,
                'user_id' => $admin->id,
                'event_type' => 'registered',
                'description' => "Aset didaftarkan: {$asset->name}",
            ]);
        }
    }

    /**
     * Data contoh (fiktif). Format:
     * [nama, kategori, kode divisi, lokasi, tanggal beli, harga, kondisi, status, merek]
     */
    private function data(): array
    {
        return [
            // Fashion
            ['Mannequin Full Body A', 'Display & Fixture', 'FSH', 'Lantai Butik Fashion', '2024-02-10', 1850000, 'good', 'active', null],
            ['Mannequin Torso B', 'Display & Fixture', 'FSH', 'Lantai Butik Fashion', '2024-02-10', 950000, 'good', 'active', null],
            ['Clothing Rack Gantung 01', 'Display & Fixture', 'FSH', 'Lantai Butik Fashion', '2024-03-05', 1200000, 'good', 'active', null],
            ['Clothing Rack Gantung 02', 'Display & Fixture', 'FSH', 'Lantai Butik Fashion', '2024-03-05', 1200000, 'fair', 'active', null],
            ['Display Shelf Kayu', 'Furnitur', 'FSH', 'Lantai Butik Fashion', '2024-03-05', 2400000, 'good', 'active', null],
            ['Cermin Fitting Room', 'Furnitur', 'FSH', 'Fitting Room', '2024-04-18', 1600000, 'fair', 'active', null],
            ['Kursi Fitting Room', 'Furnitur', 'FSH', 'Fitting Room', '2024-04-18', 750000, 'poor', 'under_maintenance', null],
            ['Meja Kasir', 'Furnitur', 'FSH', 'Kasir', '2024-01-22', 3500000, 'good', 'active', null],

            // Beauty
            ['Beauty Chair 01', 'Peralatan Beauty', 'BTY', 'Studio Beauty', '2024-05-02', 4200000, 'good', 'active', null],
            ['Beauty Chair 02', 'Peralatan Beauty', 'BTY', 'Studio Beauty', '2024-05-02', 4200000, 'good', 'active', null],
            ['Makeup Mirror LED', 'Peralatan Beauty', 'BTY', 'Studio Beauty', '2024-05-02', 2750000, 'good', 'active', null],
            ['Treatment Bed', 'Peralatan Beauty', 'BTY', 'Ruang Treatment', '2024-06-11', 6800000, 'good', 'active', null],
            ['Facial Steamer', 'Peralatan Beauty', 'BTY', 'Ruang Treatment', '2024-06-11', 1950000, 'fair', 'active', null],
            ['Facial Equipment Set', 'Peralatan Beauty', 'BTY', 'Ruang Treatment', '2024-07-01', 9500000, 'good', 'active', null],
            ['Skincare Display Rak', 'Display & Fixture', 'BTY', 'Studio Beauty', '2024-05-20', 2100000, 'good', 'active', null],
            ['Kursi Tunggu Beauty', 'Furnitur', 'BTY', 'Gudang', '2023-11-03', 650000, 'fair', 'in_storage', null],

            // Shared
            ['Komputer Kantor 01', 'Elektronik', 'SHR', 'Kantor', '2024-01-15', 8900000, 'good', 'active', 'HP'],
            ['Printer Kantor', 'Elektronik', 'SHR', 'Kantor', '2024-01-15', 2300000, 'fair', 'active', 'Epson'],
            ['CCTV Pintu Utama', 'Keamanan & Utilitas', 'SHR', 'Area Depan', '2024-02-01', 1750000, 'good', 'active', 'Hikvision'],
            ['AC Split 1 PK', 'Keamanan & Utilitas', 'SHR', 'Kantor', '2024-02-01', 4500000, 'good', 'active', 'Daikin'],
            ['Meja Kantor', 'Furnitur', 'SHR', 'Kantor', '2024-01-10', 1800000, 'good', 'active', null],
        ];
    }
}
