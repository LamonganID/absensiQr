<?php

namespace App\Livewire\Admin\ExamAllocation;

use App\Models\Exam;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
   use WithPagination;

    // Properti untuk pencarian
    public $search = '';

    // Properti untuk filter (opsional)
    public $filterExamId = null;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        // Set properti lain jika diperlukan saat inisialisasi
    }
    public function deleteAllocation($allocationId)
    {
        try {
            // Kita menggunakan DB::table karena ini adalah tabel pivot
            $deleted = DB::table('exam_allocations')
                          ->where('id', $allocationId)
                          ->delete();

            if ($deleted) {
                session()->flash('success', 'Alokasi peserta berhasil dihapus.');
                // Panggil paginasi untuk refresh data
                $this->resetPage(); 
            } else {
                session()->flash('error', 'Alokasi tidak ditemukan atau gagal dihapus.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan sistem saat menghapus data.');
        }
    }
    // --- Render Tampilan Utama ---
    public function render()
    {
       $query = DB::table('exam_allocations')
                    ->select('exam_allocations.id as allocation_id', 'exam_allocations.created_at',
                             'users.nim_nip', 'users.name as user_name',
                             'exams.start_time',
                             'subjects.name as subject_name', 'subjects.semester')
                    ->join('users', 'exam_allocations.mahasiswa_id', '=', 'users.id')
                    ->join('exams', 'exam_allocations.exam_id', '=', 'exams.id')
                    ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
                    ->orderBy('exam_allocations.created_at', 'desc');

        // 2. Terapkan logika pencarian berdasarkan NIM atau Nama Mahasiswa
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('users.nim_nip', 'like', '%' . $this->search . '%')
                  ->orWhere('users.name', 'like', '%' . $this->search . '%')
                  ->orWhere('subjects.name', 'like', '%' . $this->search . '%');
            });
        }
         $allocations = $query->paginate(15);
        return view('livewire.admin.exam-allocation.index', [
            'allocations' => $allocations,
        ]);
    }
}