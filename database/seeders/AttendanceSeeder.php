<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $examAllocations = \App\Models\examAllocation::all();

        if ($examAllocations->isEmpty()) {
            return; // No exam allocations to create attendances for
        }

        $attendances = [
            [
                'scanned_at' => now()->subMinutes(30),
                'exam_allocation_id' => $examAllocations->first()->id,
                'device_uuid' => 'device-uuid-123',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
            ],
            [
                'scanned_at' => now()->subMinutes(25),
                'exam_allocation_id' => $examAllocations->skip(1)->first()->id ?? $examAllocations->first()->id,
                'device_uuid' => 'device-uuid-456',
                'latitude' => -6.2090,
                'longitude' => 106.8460,
            ],
            [
                'scanned_at' => now()->subMinutes(20),
                'exam_allocation_id' => $examAllocations->skip(2)->first()->id ?? $examAllocations->first()->id,
                'device_uuid' => 'device-uuid-789',
                'latitude' => -6.2100,
                'longitude' => 106.8470,
            ],
            [
                'scanned_at' => now()->subMinutes(15),
                'exam_allocation_id' => $examAllocations->first()->id,
                'device_uuid' => 'device-uuid-101',
                'latitude' => -6.2110,
                'longitude' => 106.8480,
            ],
            [
                'scanned_at' => now()->subMinutes(10),
                'exam_allocation_id' => $examAllocations->skip(1)->first()->id ?? $examAllocations->first()->id,
                'device_uuid' => 'device-uuid-202',
                'latitude' => -6.2120,
                'longitude' => 106.8490,
            ],
        ];

        foreach ($attendances as $attendance) {
            \App\Models\Attendance::create($attendance);
        }
    }
}
