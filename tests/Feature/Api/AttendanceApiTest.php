<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use App\Models\Room;
use App\Models\Exam;
use App\Models\ExamAllocation;
use App\Models\Attendance;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class AttendanceApiTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        // Seed test data or create factory data here if needed
    }

    /** @test */
    public function scan_attendance_requires_authentication()
    {
        $response = $this->postJson(route('api.scan-attendance'), [
            'qr_token' => 'some_token',
        ]);
        $response->assertStatus(401);
    }

    /** @test */
    public function scan_attendance_requires_qr_token()
    {
        $user = User::factory()->create(['is_admin_eligible' => true]);
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), []);

        $response->assertStatus(422)->assertJsonValidationErrors('qr_token');
    }

    /** @test */
    public function scan_attendance_fails_if_user_not_admin_eligible()
    {
        $user = User::factory()->create(['is_admin_eligible' => false]);
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), ['qr_token' => 'token']);

        $response->assertStatus(403)->assertJson([
            'success' => false,
            'message' => 'GAGAL: Administrasi belum tuntas. Silakan hubungi keuangan.'
        ]);
    }

    /** @test */
    public function scan_attendance_fails_if_qr_token_invalid()
    {
        $user = User::factory()->create(['is_admin_eligible' => true]);
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), ['qr_token' => 'invalid_token']);

        $response->assertStatus(404)->assertJson([
            'success' => false,
            'message' => 'QR Code Salah atau Sudah Kadaluarsa. Minta pengawas refresh QR.'
        ]);
    }

    /** @test */
    public function scan_attendance_fails_if_no_exam_schedule_for_user()
    {
        $user = User::factory()->create(['is_admin_eligible' => true]);
        // Create room but no allocation for user
        $room = Room::factory()->create(['active_qr_token' => 'valid_token']);
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), ['qr_token' => $room->active_qr_token]);

        $response->assertStatus(400)->assertJson([
            'success' => false,
            'message' => 'Anda tidak memiliki jadwal ujian di ruangan ini saat ini.'
        ]);
    }

    /** @test */
    public function scan_attendance_fails_if_already_signed_in()
    {
        $user = User::factory()->create(['is_admin_eligible' => true]);
        $room = Room::factory()->create(['active_qr_token' => 'valid_token']);

        $exam = Exam::factory()->create([
            'exam_date' => Carbon::now()->toDateString(),
            'start_time' => Carbon::now()->subHour()->toTimeString(),
            'end_time' => Carbon::now()->addHour()->toTimeString(),
        ]);

        $allocation = ExamAllocation::factory()->create([
            'student_id' => $user->id,
            'room_id' => $room->id,
            'exam_id' => $exam->id,
            'status' => 'present',
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), ['qr_token' => $room->active_qr_token]);

        $response->assertStatus(409)->assertJson([
            'success' => false,
            'message' => 'Anda sudah absen sebelumnya.'
        ]);
    }

    /** @test */
    public function scan_attendance_success()
    {
        $user = User::factory()->create(['is_admin_eligible' => true]);
        $room = Room::factory()->create(['active_qr_token' => 'valid_token']);

        $exam = Exam::factory()->create([
            'exam_date' => Carbon::now()->toDateString(),
            'start_time' => Carbon::now()->subHour()->toTimeString(),
            'end_time' => Carbon::now()->addHour()->toTimeString(),
        ]);

        $allocation = ExamAllocation::factory()->create([
            'student_id' => $user->id,
            'room_id' => $room->id,
            'exam_id' => $exam->id,
            'status' => 'absent',
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson(route('api.scan-attendance'), [
            'qr_token' => $room->active_qr_token,
            'device_uuid' => 'test-device-uuid',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Absensi Berhasil! Selamat Mengerjakan.',
                'data' => [
                    'name' => $user->name,
                    'nim' => $user->nim_nip,
                    'room' => $room->name,
                ]
            ]);

        $this->assertDatabaseHas('exam_allocations', [
            'id' => $allocation->id,
            'status' => 'present',
        ]);

        $this->assertDatabaseHas('attendances', [
            'exam_allocation_id' => $allocation->id,
            'device_uuid' => 'test-device-uuid',
        ]);
    }
}
