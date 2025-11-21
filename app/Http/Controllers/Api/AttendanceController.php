<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\ExamAllocation;
use App\Models\attendances;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Handle incoming QR Scan from Android
     */
    public function store(Request $request)
    {
        // 1. Validasi Input dari Android
        $request->validate([
            'qr_token' => 'required|string', // Token yang didapat dari hasil scan
            'device_uuid' => 'nullable|string', // ID Unik HP (opsional, untuk keamanan)
        ]);

        // Ambil data mahasiswa yang sedang login (via Token Sanctum)
        $user = $request->user();

        // ==========================================
        // LOGIC 1: Cek Status Administrasi Keuangan
        // ==========================================
        if (!$user->is_admin_eligible) {
            return response()->json([
                'success' => false,
                'message' => 'ABSENSI DITOLAK: Anda memiliki tunggakan administrasi. Silakan hubungi bagian keuangan.'
            ], 403); // 403 Forbidden
        }

        // ==========================================
        // LOGIC 2: Cek Validasi QR Code
        // ==========================================
        // Cari ruangan yang punya token QR tersebut
        $room = Room::where('active_qr_token', $request->qr_token)->first();

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah kadaluarsa. Minta pengawas merefresh QR.'
            ], 404);
        }

        // ==========================================
        // LOGIC 3: Cek Jadwal Ujian (Cross-Check)
        // ==========================================
        // Cari: Apakah User ini punya jadwal, DI RUANGAN INI, PADA JAM SEKARANG?
        
        $now = Carbon::now(); // Waktu sekarang
        
        $allocation = ExamAllocation::with(['exam.subject'])
            ->where('student_id', $user->id)
            ->where('room_id', $room->id) // Harus di ruangan yang sesuai QR
            ->whereHas('exam', function($query) use ($now) {
                // Filter berdasarkan Tanggal Hari Ini
                $query->whereDate('exam_date', $now->toDateString())
                      // Filter Jam: Harus di antara jam mulai dan selesai
                      // (Opsional: Tambahkan toleransi keterlambatan jika perlu)
                      ->whereTime('start_time', '<=', $now->toTimeString())
                      ->whereTime('end_time', '>=', $now->toTimeString());
            })
            ->first();

        // Jika tidak ditemukan jadwal yang cocok
        if (!$allocation) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki jadwal ujian di ruangan ini pada jam sekarang.'
            ], 400);
        }

        // ==========================================
        // LOGIC 4: Cek Duplikasi (Sudah Absen?)
        // ==========================================
        if ($allocation->status === 'present') {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah tercatat HADIR sebelumnya.'
            ], 409); // 409 Conflict
        }

        // ==========================================
        // FINAL: Simpan Data Absensi
        // ==========================================
        
        // 1. Update status di tabel alokasi ujian
        $allocation->update(['status' => 'present']);

        // 2. Catat log detail scan ke tabel attendances
        attendances::create([
            'exam_allocation_id' => $allocation->id,
            'scanned_at' => $now,
            'device_uuid' => $request->device_uuid, // Simpan ID HP jika ada
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Absen! Selamat Mengerjakan.',
            'data' => [
                'student_name' => $user->name,
                'nim' => $user->nim_nip,
                'subject' => $allocation->exam->subject->name,
                'room' => $room->name,
                'time' => $now->format('H:i:s')
            ]
        ], 200);
    }
}