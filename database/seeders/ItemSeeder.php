<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'Alat Tulis Kantor' => [
                ['code' => 'ATK-001', 'name' => 'Pulpen Standard AE7', 'unit' => 'pcs', 'stock' => 120],
                ['code' => 'ATK-002', 'name' => 'Pensil 2B Faber Castell', 'unit' => 'pcs', 'stock' => 80],
                ['code' => 'ATK-003', 'name' => 'Spidol Whiteboard Snowman', 'unit' => 'pcs', 'stock' => 4],
                ['code' => 'ATK-004', 'name' => 'Penghapus Papan Tulis', 'unit' => 'pcs', 'stock' => 15],
                ['code' => 'ATK-005', 'name' => 'Kertas HVS A4 80gsm', 'unit' => 'rim', 'stock' => 45],
                ['code' => 'ATK-006', 'name' => 'Stapler Kenko No. 10', 'unit' => 'pcs', 'stock' => 12],
                ['code' => 'ATK-007', 'name' => 'Isi Staples No. 10', 'unit' => 'box', 'stock' => 30],
                ['code' => 'ATK-008', 'name' => 'Map Plastik Snelhecter', 'unit' => 'pcs', 'stock' => 60],
            ],
            'Peralatan Elektronik' => [
                ['code' => 'ELK-001', 'name' => 'Laptop Lenovo ThinkPad', 'unit' => 'unit', 'stock' => 5],
                ['code' => 'ELK-002', 'name' => 'Printer Epson L3210', 'unit' => 'unit', 'stock' => 3],
                ['code' => 'ELK-003', 'name' => 'Proyektor Epson EB-X51', 'unit' => 'unit', 'stock' => 2],
                ['code' => 'ELK-004', 'name' => 'Keyboard Wireless Logitech', 'unit' => 'pcs', 'stock' => 4],
                ['code' => 'ELK-005', 'name' => 'Mouse Optik Logitech', 'unit' => 'pcs', 'stock' => 3],
            ],
            'Perlengkapan Kebersihan' => [
                ['code' => 'KBR-001', 'name' => 'Sapu Lidi', 'unit' => 'pcs', 'stock' => 10],
                ['code' => 'KBR-002', 'name' => 'Kain Pel', 'unit' => 'pcs', 'stock' => 8],
                ['code' => 'KBR-003', 'name' => 'Cairan Pembersih Lantai', 'unit' => 'botol', 'stock' => 20],
                ['code' => 'KBR-004', 'name' => 'Tempat Sampah Plastik', 'unit' => 'unit', 'stock' => 6],
            ],
            'Furniture Kantor' => [
                ['code' => 'FRN-001', 'name' => 'Kursi Kantor Ergonomis', 'unit' => 'unit', 'stock' => 15],
                ['code' => 'FRN-002', 'name' => 'Meja Kerja Kayu', 'unit' => 'unit', 'stock' => 10],
                ['code' => 'FRN-003', 'name' => 'Lemari Arsip Besi', 'unit' => 'unit', 'stock' => 4],
                ['code' => 'FRN-004', 'name' => 'Whiteboard 90x120cm', 'unit' => 'unit', 'stock' => 3],
            ],
            'Consumables Cetak' => [
                ['code' => 'CTK-001', 'name' => 'Toner Printer HP 85A', 'unit' => 'pcs', 'stock' => 2],
                ['code' => 'CTK-002', 'name' => 'Tinta Printer Epson 003', 'unit' => 'botol', 'stock' => 25],
                ['code' => 'CTK-003', 'name' => 'Kertas Foto Glossy A4', 'unit' => 'pack', 'stock' => 18],
            ],
        ];

        foreach ($items as $categoryName => $categoryItems) {
            $category = Category::where('name', $categoryName)->first();

            if (! $category) {
                continue;
            }

            foreach ($categoryItems as $item) {
                Item::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'unit' => $item['unit'],
                        'stock' => $item['stock'],
                    ]
                );
            }
        }
    }
}
