<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\ExamAllocation;
use App\Models\Attendance;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    /**
     * Handle Request Scan dari Android
     */
    public function store(Request $request)
    {
        try {
            // 1. Validasi Input dengan batasan panjang string
            $request->validate([
                'qr_token' => 'required|string|max:255',
                'device_uuid' => 'nullable|string|max:255',
            ]);

            // Ambil user yang sedang login (Dari Token Sanctum)
            $user = $request->user();

            // ---------------------------------------------------------
            // LOGIC 1: Cek Status Administrasi (Syarat Utama)
            // ---------------------------------------------------------
            if (!$user->is_admin_eligible) {
                return response()->json([
                    'success' => false,
                    'message' => 'GAGAL: Administrasi belum tuntas. Silakan hubungi keuangan.'
                ], 403);
            }

            // ---------------------------------------------------------
            // LOGIC 2: Cek Apakah QR Code Valid?
            // ---------------------------------------------------------
            $room = Room::where('active_qr_token', $request->qr_token)->first();

            if (!$room) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code Salah atau Sudah Kadaluarsa. Minta pengawas refresh QR.'
                ], 404);
            }

            // ---------------------------------------------------------
            // LOGIC 3: Cek Jadwal (Cross-Check Mahasiswa & Ruangan)
            // ---------------------------------------------------------
            $now = Carbon::now();

            $allocation = ExamAllocation::with('exam.subject')
                ->where('student_id', $user->id)
                ->where('room_id', $room->id)
                ->whereHas('exam', function ($query) use ($now) {
                    $query->whereDate('exam_date', $now->toDateString())
                          ->whereTime('start_time', '<=', $now->toTimeString())
                          ->whereTime('end_time', '>=', $now->toTimeString());
                })
                ->first();

            if (!$allocation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki jadwal ujian di ruangan ini saat ini.'
                ], 400);
            }

            // ---------------------------------------------------------
            // LOGIC 4: Cek Duplikasi (Jangan sampai absen 2x)
            // ---------------------------------------------------------
            if (strtolower($allocation->status) === 'present') {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen sebelumnya.'
                ], 409);
            }

            // ---------------------------------------------------------
            // FINAL: Simpan Data Absensi dengan Transaction
            // ---------------------------------------------------------
            DB::beginTransaction();

            try {
                $allocation->update(['status' => 'present']);

                Attendance::create([
                    'exam_allocation_id' => $allocation->id,
                    'scanned_at' => $now,
                    'device_uuid' => $request->device_uuid,
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data absensi.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Absensi Berhasil! Selamat Mengerjakan.',
                'data' => [
                    'name' => $user->name,
                    'nim' => $user->nim_nip,
                    'subject' => $allocation->exam->subject->name,
                    'room' => $room->name,
                    'time' => $now->format('H:i'),
                ],
            ], 200);
        } catch (ValidationException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors' => $ex->errors(),
            ], 422);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
                'error' => $ex->getMessage(),
            ], 500);
        }
    }
}
