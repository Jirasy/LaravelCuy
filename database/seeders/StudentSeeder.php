<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::updateOrCreate(
            ['std_nis' => 123456789],
            [
                'std_name' => 'John Doe',
                'std_status' => 1,
            ],
        );
    }
}
