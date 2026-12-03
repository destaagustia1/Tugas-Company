<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::create([
            'nama_perusahaan' => 'PT XIN LIANG INDONESIA',
            'alamat' => 'Cikupa, Banten, Indonesia',
        ]);
    }
}