<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('galleries')->truncate();

        DB::table('galleries')->insert([
            [
                'title' => 'Nike',
                'description' => 'Hasil sablon transfer premium untuk produk Nike.',
                'kategori' => 'Transfer Sablon',
                'image' => 'images1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'SHOELACES Black',
                'description' => 'Tali sepatu hitam dengan sablon rapi dan awet.',
                'kategori' => 'Tali Sepatu',
                'image' => 'images2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'SHOELACES Grey',
                'description' => 'Tali sepatu abu-abu, cocok untuk sepatu casual dan sport.',
                'kategori' => 'Tali Sepatu',
                'image' => 'images3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}