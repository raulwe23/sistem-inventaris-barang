<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alat Tulis Kantor',
            'Peralatan Elektronik',
            'Perlengkapan Kebersihan',
            'Furniture Kantor',
            'Consumables Cetak',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(['name' => $name]);
        }
    }
}
