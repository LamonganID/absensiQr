<?php

namespace App\Livewire\Admin;

use App\Models\Exam;
use App\Models\User;
use App\Models\Room;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExamAllocationForm extends Component
{
    // Properti untuk menampung input form
    public $exam_id;
    public $room_id;
    public $nim_list = ''; // Input area untuk list NIM

    // Status dan Hasil Laporan
    public $successMessage = '';
    public $errorMessage = '';
    public $report = [
        'total_nim_processed' => 0,
        'newly_allocated' => 0,
        'already_allocated' => 0,
        'invalid_nim' => [],
    ];

    // Daftar ujian yang tersedia untuk dropdown
    public $exams = [];
    public $rooms = [];

    public function mount()
    {
        // Ambil daftar ujian saat komponen dimuat.
        $this->exams = Exam::with(['subject', 'examAllocations.room'])
                           ->orderBy('start_time', 'asc')
                           ->get();

        // Ambil daftar ruangan
        $this->rooms = Room::orderBy('name', 'asc')->get();
    }

    protected function rules()
    {
        return [
            'exam_id' => ['required', 'integer', Rule::exists('exams', 'id')],
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')],
            'nim_list' => ['required', 'string'],
        ];
    }

    // --- Fungsi Utama: Proses Alokasi Massal ---
    public function allocate()
    {
        // Reset pesan dan laporan
        $this->resetValidation();
        $this->successMessage = '';
        $this->errorMessage = '';
        $this->report = [
            'total_nim_processed' => 0,
            'newly_allocated' => 0,
            'already_allocated' => 0,
            'invalid_nim' => [],
        ];

        // 1. Validasi dasar input
        $this->validate();

        // 2. Bersihkan dan Pisahkan NIM
        $rawNims = preg_split('/[\r\n,; ]+/', trim($this->nim_list), -1, PREG_SPLIT_NO_EMPTY);
        $uniqueNims = array_unique($rawNims);
        $this->report['total_nim_processed'] = count($uniqueNims);

        if (empty($uniqueNims)) {
            $this->errorMessage = 'Daftar NIM kosong setelah pembersihan. Harap masukkan NIM yang valid.';
            return;
        }

        // 3. Identifikasi User yang Valid (Hanya Role 'mahasiswa')
        // Menggunakan kolom 'nim_nip' sesuai perubahan Anda
        $validUsers = User::whereIn('nim_nip', $uniqueNims) 
                            ->where('role', 'mahasiswa')
                            ->get(['id', 'nim_nip'])
                            ->keyBy('nim_nip');

        $exam = Exam::find($this->exam_id);
        if (!$exam) {
            $this->errorMessage = 'Jadwal ujian tidak ditemukan.';
            return;
        }

        // 4. Identifikasi Alokasi yang Sudah Ada
        // Menggunakan kolom 'mahasiswa_id' sesuai perubahan Anda
        $existingUserIds = DB::table('exam_allocations')
                             ->where('exam_id', $this->exam_id)
                             ->pluck('mahasiswa_id') // Benar, kolom untuk pengecekan
                             ->toArray();
        
        $userIdsToAllocate = [];

        foreach ($uniqueNims as $nim) {
            if (isset($validUsers[$nim])) {
                $userId = $validUsers[$nim]->id;
                
                if (in_array($userId, $existingUserIds)) {
                    $this->report['already_allocated']++;
                } else {
                    $userIdsToAllocate[] = $userId;
                }
            } else {
                $this->report['invalid_nim'][] = $nim;
            }
        }

        // 5. Masukkan ke Database (Tabel Pivot: exam_allocations)
        if (!empty($userIdsToAllocate)) {
            try {
                // Gunakan insert massal untuk efisiensi
                $dataToInsert = array_map(function ($userId) {
                    return [
                        'exam_id' => $this->exam_id,
                        'mahasiswa_id' => $userId,
                        'room_id' => $this->room_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }, $userIdsToAllocate);

                DB::table('exam_allocations')->insert($dataToInsert);
                $this->report['newly_allocated'] = count($userIdsToAllocate);
                
                $successMsg = 'Alokasi peserta berhasil! ' . $this->report['newly_allocated'] . ' peserta baru dialokasikan.';
                session()->flash('success', $successMsg);

                return $this->redirect(route('admin.exam-allocations.index'));

            } catch (\Exception $e) {
                // Log error detail untuk debugging lebih lanjut
                Log::error("Exam Allocation Insert Error: " . $e->getMessage());
                $this->errorMessage = 'Terjadi kesalahan database saat menyimpan data. (Lihat log server untuk detail: ' . $e->getMessage() . ')';
            }
        } else {
            session()->flash('success', 'Proses selesai. Tidak ada peserta baru yang dialokasikan.');

            return $this->redirect(route('admin.exam-allocations.index'));
        }
        
        $this->report['invalid_nim'] = array_unique($this->report['invalid_nim']); 
    }

    public function render()
    {
        return view('livewire.admin.exam-allocation-form'); 
    }
}