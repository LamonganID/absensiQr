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
        // User::factory(10)->create();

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

        User::updateOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'mahasiswa User',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
                'address' => 'Jl. Example No. 123, Kota Contoh',
                'nim_nip' => '1234567890',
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
            AttendancesSeeder::class,
            SubjectSeeder::class,
            ExamAllocationSeeder::class,
        ]);
    }
}
