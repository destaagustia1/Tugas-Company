<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::truncate();

        $data = [
            [
                'title' => 'Nike - Sablon Transfer Premium',
                'content' => 'Lembaran film transfer sablon untuk produk Nike dengan teknologi Heat Press. Hasil sablon tajam, warna awet, dan lolos QC Pass standar export.',
                'author' => 'Admin',
                'status' => 'Preorder',
            ],
            [
                'title' => 'Adidas - Strip & Logo Sablon',
                'content' => 'Produksi strip dan logo Adidas menggunakan Screen Printing. Material polyester berkualitas, presisi tinggi untuk sepatu dan apparel.',
                'author' => 'Admin',
                'status' => 'On Machine',
            ],
            [
                'title' => 'Shoelaces Printing - Tali Sepatu Custom',
                'content' => 'Sablon tali sepatu custom dengan berbagai warna dan motif. Cocok untuk brand sepatu lokal maupun export, proses cepat dan rapi.',
                'author' => 'Admin',
                'status' => 'QC Pass',
            ],
        ];

        foreach ($data as $d) {
            Article::create($d);
        }
    }
}