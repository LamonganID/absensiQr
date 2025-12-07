<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = \App\Models\Subject::all();

        if ($subjects->isEmpty()) {
            return; // No subjects to create exams for
        }

        $exams = [
            [
                'subject_id' => $subjects->first()->id,
                'examp_date' => now()->addDays(1)->toDateString(),
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
            ],
            [
                'subject_id' => $subjects->skip(1)->first()->id ?? $subjects->first()->id,
                'examp_date' => now()->addDays(2)->toDateString(),
                'start_time' => '10:30:00',
                'end_time' => '12:30:00',
            ],
            [
                'subject_id' => $subjects->skip(2)->first()->id ?? $subjects->first()->id,
                'examp_date' => now()->addDays(3)->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
            ],
            [
                'subject_id' => $subjects->skip(3)->first()->id ?? $subjects->first()->id,
                'examp_date' => now()->addDays(4)->toDateString(),
                'start_time' => '15:30:00',
                'end_time' => '17:30:00',
            ],
            [
                'subject_id' => $subjects->skip(4)->first()->id ?? $subjects->first()->id,
                'examp_date' => now()->addDays(5)->toDateString(),
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
            ],
        ];

        foreach ($exams as $exam) {
            \App\Models\Exam::create($exam);
        }
    }
}
