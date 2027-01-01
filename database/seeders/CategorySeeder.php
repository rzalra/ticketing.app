<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Konser'],
            ['nama' => 'Seminar'],
            ['nama' => 'Workshop'],
        ];

        foreach ($categories as $category) {
            Kategori::create(['nama' => $category['nama']]);
        }
    }
}
