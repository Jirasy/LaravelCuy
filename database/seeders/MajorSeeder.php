<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Major::updateOrCreate(
            ['mjr_abreviation' => 'PPLG'],
            ['mjr_name' => 'Pemograman Perangkat Lunak dan Game'],
        );

        Major::updateOrCreate(
            ['mjr_abreviation' => 'RPL'],
            ['mjr_name' => 'Rekayasa Perangkat Lunak'],
        );

        Major::updateOrCreate(
            ['mjr_abreviation' => 'TKJ'],
            ['mjr_name' => 'Teknik Komputer dan Jaringan'],
        );
    }
}
