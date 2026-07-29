<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['key' => 'items.create', 'label' => 'Tambah Barang', 'group' => 'Barang'],
            ['key' => 'items.edit', 'label' => 'Edit Barang', 'group' => 'Barang'],
            ['key' => 'items.delete', 'label' => 'Hapus Barang', 'group' => 'Barang'],
            ['key' => 'categories.manage', 'label' => 'Kelola Kategori (Tambah/Edit/Hapus)', 'group' => 'Kategori'],
            ['key' => 'transactions.edit', 'label' => 'Edit Transaksi', 'group' => 'Transaksi'],
            ['key' => 'transactions.delete', 'label' => 'Hapus Transaksi', 'group' => 'Transaksi'],
            ['key' => 'reports.view', 'label' => 'Lihat & Export Laporan', 'group' => 'Laporan'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['key' => $permission['key']],
                [
                    'label' => $permission['label'],
                    'group' => $permission['group'],
                    // staff_allowed sengaja tidak di-overwrite kalau sudah ada,
                    // supaya pengaturan admin sebelumnya tidak ke-reset saat re-seed
                ]
            );
        }
    }
}
