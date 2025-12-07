<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExamAllocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exams = \App\Models\Exam::all();
        $rooms = \App\Models\Room::all();
        $mahasiswas = \App\Models\User::where('role', 'mahasiswa')->get();

        if ($exams->isEmpty() || $rooms->isEmpty() || $mahasiswas->isEmpty()) {
            return; // No data to create allocations
        }

        $allocations = [
            [
                'exam_id' => $exams->first()->id,
                'mahasiswa_id' => $mahasiswas->first()->id,
                'room_id' => $rooms->first()->id,
                'status' => 'scheduled',
            ],
            [
                'exam_id' => $exams->skip(1)->first()->id ?? $exams->first()->id,
                'mahasiswa_id' => $mahasiswas->skip(1)->first()->id ?? $mahasiswas->first()->id,
                'room_id' => $rooms->skip(1)->first()->id ?? $rooms->first()->id,
                'status' => 'scheduled',
            ],
            [
                'exam_id' => $exams->skip(2)->first()->id ?? $exams->first()->id,
                'mahasiswa_id' => $mahasiswas->first()->id,
                'room_id' => $rooms->skip(2)->first()->id ?? $rooms->first()->id,
                'status' => 'absent',
            ],
            [
                'exam_id' => $exams->skip(3)->first()->id ?? $exams->first()->id,
                'mahasiswa_id' => $mahasiswas->skip(1)->first()->id ?? $mahasiswas->first()->id,
                'room_id' => $rooms->skip(3)->first()->id ?? $rooms->first()->id,
                'status' => 'scheduled',
            ],
            [
                'exam_id' => $exams->skip(4)->first()->id ?? $exams->first()->id,
                'mahasiswa_id' => $mahasiswas->first()->id,
                'room_id' => $rooms->skip(4)->first()->id ?? $rooms->first()->id,
                'status' => 'present',
            ],
        ];

        foreach ($allocations as $allocation) {
            \App\Models\examAllocation::updateOrCreate(
                [
                    'exam_id' => $allocation['exam_id'],
                    'mahasiswa_id' => $allocation['mahasiswa_id'],
                ],
                $allocation
            );
        }
    }
}
