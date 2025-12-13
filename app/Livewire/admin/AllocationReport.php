<?php

namespace App\Livewire\Admin;

use App\Models\Exam;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

// #[Layout('layouts.app')] 
class AllocationReport extends Component
{
    use WithPagination;

    // Properti untuk filter
    public $filterExamId = '';
    public $filterRoomId = ''; 

    // Daftar master data untuk filter
    public $exams = [];
    public $rooms = [];

    // --- Life Cycle Hook: mount ---
    public function mount()
    {
        // Ambil daftar ujian dan ruangan saat komponen dimuat.
        $this->exams = Exam::with('subject')
                           ->orderBy('start_time', 'asc')
                           ->get();
        $this->rooms = Room::orderBy('name', 'asc')->get();
    }

    // Fungsi Pembantu untuk Mendapatkan Query Data
    protected function getBaseQuery()
    {
        $query = DB::table('exam_allocations')
                    ->select('exam_allocations.id as allocation_id', 
                             'users.nim_nip', 'users.name as user_name',
                             'exams.start_time',
                             'rooms.name as room_name', 
                             'subjects.name as subject_name', 'subjects.code as subject_code')
                    ->join('users', 'exam_allocations.mahasiswa_id', '=', 'users.id')
                    ->join('exams', 'exam_allocations.exam_id', '=', 'exams.id')
                    ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
                    ->leftJoin('rooms', 'exam_allocations.room_id', '=', 'rooms.id');
        
        // Terapkan Filter Ujian
        if ($this->filterExamId) {
            $query->where('exam_allocations.exam_id', $this->filterExamId);
        }

        // Terapkan Filter Ruangan
        if ($this->filterRoomId) {
            $query->where('exam_allocations.room_id', $this->filterRoomId);
        }
        
        return $query->orderBy('subjects.name', 'asc')
                     ->orderBy('rooms.name', 'asc') 
                     ->orderBy('users.nim_nip', 'asc'); 
    }

    // Fungsi untuk mendapatkan metrik ringkasan
    public function getSummaryMetrics()
    {
        // Clone query tanpa pagination untuk menghitung total
        $totalAllocations = $this->getBaseQuery()->count();
        
        // Hanya hitung alokasi unik untuk mendapatkan jumlah ruangan yang digunakan
        $uniqueRoomsUsed = DB::table('exam_allocations')
                             ->distinct('room_id')
                             ->when($this->filterExamId, function($query) {
                                 $query->where('exam_id', $this->filterExamId);
                             })
                             ->pluck('room_id')
                             ->count();
                             
        // Mendapatkan jumlah NIM unik yang dialokasikan
        $uniqueStudents = $this->getBaseQuery()
                               ->distinct('nim_nip')
                               ->count('nim_nip');

        return [
            'total_allocated' => $totalAllocations,
            'unique_students' => $uniqueStudents,
            'rooms_used' => $uniqueRoomsUsed,
        ];
    }


    public function render()
    {
        // Ambil data laporan
        $allocations = $this->getBaseQuery()->paginate(25);
        $metrics = $this->getSummaryMetrics();
        
        return view('livewire.admin.allocation-report', [
            'allocations' => $allocations,
            'metrics' => $metrics,
        ]);
    }
}