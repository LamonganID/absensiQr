<?php

namespace App\Livewire\Admin\ExamAllocation;

use App\Models\Exam;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
	use WithPagination;

	// Properti untuk pencarian
	public $search = '';

	// Properti untuk filter
	public $filterExamId = ''; // Ubah ke string untuk opsi default null/kosong

	protected $listeners = ['refreshComponent' => '$refresh'];

	// Daftar ujian untuk dropdown filter
	public $examsForFilter = [];

	// --- Life Cycle Hook: mount ---
	public function mount()
	{
		// Ambil daftar ujian saat komponen dimuat.
		$this->examsForFilter = Exam::with('subject')
			->orderBy('start_time', 'asc')
			->get();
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
				'rooms.name as room_name', // Ambil nama ruangan
				'subjects.name as subject_name', 'subjects.semester')
			// Join menggunakan 'mahasiswa_id' sesuai struktur DB Anda
			->join('users', 'exam_allocations.mahasiswa_id', '=', 'users.id')
			->join('exams', 'exam_allocations.exam_id', '=', 'exams.id')
			->join('subjects', 'exams.subject_id', '=', 'subjects.id')
			// Join ke tabel rooms
			->leftJoin('rooms', 'exam_allocations.room_id', '=', 'rooms.id')
			->orderBy('exam_allocations.created_at', 'desc');

		// 1. Terapkan Filter Ujian
		if ($this->filterExamId) {
			$query->where('exam_allocations.exam_id', $this->filterExamId);
		}

		// 2. Terapkan logika pencarian
		if ($this->search) {
			$query->where(function ($q) {
				$q->where('users.nim_nip', 'like', '%' . $this->search . '%')
					->orWhere('users.name', 'like', '%' . $this->search . '%')
					->orWhere('subjects.name', 'like', '%' . $this->search . '%');
			});
		}

		// Filter hanya untuk mahasiswa
		$query->where('users.role', 'mahasiswa');

		$allocations = $query->paginate(15);
		return view('livewire.Admin.exam-allocation.index', [
			'allocations' => $allocations,
			'examsForFilter' => $this->examsForFilter,
		]);
	}
}
