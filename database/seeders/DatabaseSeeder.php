<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ]
        );

        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'mahasiswa User',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
                'address' => 'Jl. Example No. 123, Kota Contoh',
                'nim_nip' => '1234567890',
                'semester' => 7,
                'is_admin_eligible' => true,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'dosen@example.com'],
            [
                'name' => 'dosen User',
                'password' => bcrypt('password'),
                'role' => 'dosen',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ]
        );

        $this->call([
            RoomSeeder::class,
            ExamSeeder::class,
            SubjectSeeder::class,
        ]);

        // Buat alokasi ujian untuk mahasiswa
        $this->createExamAllocationForMahasiswa($mahasiswa);

        $this->call([
            AttendanceSeeder::class,
            ExamAllocationSeeder::class,
        ]);
    }

    /**
     * Create exam allocation for mahasiswa with specific room and exam
     */
    private function createExamAllocationForMahasiswa($mahasiswa): void
    {
        $exam = \App\Models\Exam::first() ?? \App\Models\Exam::factory()->create();
        $room = \App\Models\Room::first() ?? \App\Models\Room::factory()->create();

        \App\Models\examAllocation::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'room_id' => $room->id,
                'status' => 'scheduled',
            ]
        );
    }
}
