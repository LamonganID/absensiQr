<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'code' => 'MK001',
                'name' => 'Matematika Dasar',
                'semester' => 1,
            ],
            [
                'code' => 'MK002',
                'name' => 'Fisika Dasar',
                'semester' => 1,
            ],
            [
                'code' => 'MK003',
                'name' => 'Kimia Dasar',
                'semester' => 2,
            ],
            [
                'code' => 'MK004',
                'name' => 'Bahasa Indonesia',
                'semester' => 1,
            ],
            [
                'code' => 'MK005',
                'name' => 'Bahasa Inggris',
                'semester' => 2,
            ],
        ];

        foreach ($subjects as $subject) {
            \App\Models\Subject::updateOrCreate(
                ['code' => $subject['code']],
                $subject
            );
        }
    }
}
