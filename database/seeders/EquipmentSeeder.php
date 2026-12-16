<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Seed contoh data peralatan.
     */
    public function run(): void
    {
        $samples = [
            ['code' => 'PC-001', 'name' => 'Laptop Administrasi', 'category' => 'Komputer', 'status' => 'aktif'],
            ['code' => 'NET-001', 'name' => 'Router Kantor', 'category' => 'Jaringan', 'status' => 'aktif'],
            ['code' => 'PJ-001', 'name' => 'Proyektor Ruang Rapat', 'category' => 'Proyektor', 'status' => 'nonaktif'],
            ['code' => 'SEC-001', 'name' => 'Kamera CCTV Lobi', 'category' => 'Keamanan', 'status' => 'aktif'],
        ];

        foreach ($samples as $sample) {
            $category = Category::where('name', $sample['category'])->firstOrFail();

            Equipment::updateOrCreate(
                ['code' => $sample['code']],
                [
                    'name' => $sample['name'],
                    'category_id' => $category->id,
                    'status' => $sample['status'],
                ],
            );
        }
    }
}
