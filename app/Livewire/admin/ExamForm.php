<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Exam; // Model Exam
use App\Models\Subject; // Dependency: Mata Kuliah
use App\Models\Room; // Dependency: Ruangan

class ExamForm extends Component
{
    // Properti untuk menampung input form
    public $examId;
    public $subject_id;
    public $room_id;
    public $start_time; // Waktu mulai ujian
    public $end_time;   // Waktu selesai ujian
    
    // Properti untuk menampung objek Exam jika sedang dalam mode Edit
    public $exam;
    
    // Data untuk Dropdown
    public $subjects = [];
    public $rooms = [];

    // --- 1. SET PROPERTI & DEPENDENSI (Mount) ---
    public function mount(Exam $exam = null)
    {
        // Ambil semua data Subjects dan Rooms untuk dropdown
        $this->subjects = Subject::orderBy('code')->get();
        $this->rooms = Room::orderBy('name')->get();
        
        if ($exam && $exam->exists) {
            // Mode EDIT
            $this->exam = $exam;
            $this->examId = $exam->id;
            $this->subject_id = $exam->subject_id;
            $this->room_id = $exam->room_id;
            
            // Format waktu ke format yang kompatibel dengan input datetime-local HTML
            $this->start_time = \Carbon\Carbon::parse($exam->start_time)->format('Y-m-d\TH:i');
            $this->end_time = \Carbon\Carbon::parse($exam->end_time)->format('Y-m-d\TH:i');
        }
    }

    // --- 2. VALIDASI ---
    protected function rules()
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required|date',
            // Pastikan waktu selesai lebih dari waktu mulai
            'end_time' => 'required|date|after:start_time', 
        ];
    }
    
    // Opsi: Validasi real-time
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    // --- 3. FUNGSI SIMPAN/UPDATE ---
    public function save()
    {
        $this->validate();

        $data = [
            'subject_id' => $this->subject_id,
            'room_id' => $this->room_id,
            'start_time' => \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $this->start_time)->toDateTimeString(),
            'end_time' => \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $this->end_time)->toDateTimeString(),
        ];

        if ($this->examId) {
            // MODE UPDATE
            $this->exam->update($data);
            $message = 'Jadwal Ujian berhasil diperbarui!';
        } else {
            // MODE CREATE
            Exam::create($data);
            $message = 'Jadwal Ujian berhasil ditambahkan!';
        }

        // Redirect ke halaman index Jadwal Ujian
        return redirect()->route('exams.index')->with('success', $message);
    }

    public function render()
    {
        return view('livewire.admin.exam-form');
    }
}