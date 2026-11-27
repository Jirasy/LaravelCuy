<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Major::query()->each(function (Major $major): void {
            foreach ([10, 11, 12] as $level) {
                $major->classes()->firstOrCreate([
                    'cls_level' => $level,
                    'cls_number' => 1,
                ]);
            }
        });
    }
}
