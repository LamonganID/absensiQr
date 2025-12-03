<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Exam;
use App\Models\User;
use App\Models\ExamAllocation;

class ExamAllocationForm extends Component
{
    // Properti input
    public $exam_id;
    public $nim_list = '';
    
    // Data untuk Dropdown
    public $exams = [];

    // State untuk feedback
    public $resultMessage = '';
    public $resultType = ''; // 'success' atau 'error'

    public function mount()
    {
        // Ambil jadwal ujian yang belum selesai (berdasarkan start_time)
        $this->exams = Exam::where('end_time', '>', now())
                           ->with(['subject', 'room'])
                           ->latest('start_time')
                           ->get();
    }

    protected function rules()
    {
        return [
            'exam_id' => 'required|exists:exams,id',
            'nim_list' => 'required|string',
        ];
    }

    // --- FUNGSI PROSES ALOKASI ---
    public function allocate()
    {
        $this->validate();
        $this->resetResult();

        // 1. Parsing NIM: Pisahkan NIM berdasarkan baris baru, koma, atau spasi, dan bersihkan
        $nims = collect(preg_split('/\s*[\r\n,;]+\s*/', $this->nim_list))
                ->filter() // Hapus baris kosong
                ->map(fn($nim) => strtoupper(trim($nim))) // Bersihkan & ubah ke huruf besar
                ->unique() // Pastikan tidak ada duplikasi NIM di input
                ->all();

        if (empty($nims)) {
            $this->setResult('error', 'Daftar NIM tidak boleh kosong setelah dibersihkan.');
            return;
        }

        // 2. Cek user_id yang valid
        $users = User::whereIn('nim', $nims)->pluck('id', 'nim');
        
        $nimNotFoundCount = count($nims) - $users->count();
        $nimNotFound = collect($nims)->diff($users->keys());

        if ($users->isEmpty()) {
            $this->setResult('error', 'Tidak ada NIM yang valid ditemukan dalam sistem.');
            return;
        }

        // 3. Persiapan data untuk penyimpanan massal
        $exam = Exam::find($this->exam_id);
        $dataToInsert = [];
        
        foreach ($users as $nim => $user_id) {
            $dataToInsert[] = [
                'exam_id' => $this->exam_id,
                'user_id' => $user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // 4. Hapus alokasi lama (jika ada) untuk ujian ini
        // Agar admin bisa me-replace daftar peserta.
        ExamAllocation::where('exam_id', $this->exam_id)->delete();

        // 5. Simpan data baru
        ExamAllocation::insert($dataToInsert);
        
        $totalAllocated = count($dataToInsert);
        
        // 6. Set pesan sukses/error
        $message = "Berhasil mengalokasikan **$totalAllocated** peserta untuk ujian: {$exam->subject->code} di {$exam->room->name}.";
        
        if ($nimNotFoundCount > 0) {
            $message .= " **Perhatian:** $nimNotFoundCount NIM tidak ditemukan di database users: " . $nimNotFound->implode(', ');
        }

        $this->setResult('success', $message);
        $this->reset(['nim_list']);
    }

    private function setResult(string $type, string $message)
    {
        $this->resultType = $type;
        $this->resultMessage = $message;
    }
    
    private function resetResult()
    {
        $this->resultType = '';
        $this->resultMessage = '';
    }

    public function render()
    {
        return view('livewire.admin.exam-allocation-form');
    }
}