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
    public $start_time; 
    public $end_time;   
    
    public $exam;
    
    // Data untuk Dropdown
    public $subjects = [];
    public $rooms = [];

    public function mount(Exam $exam = null)
    {
        $this->subjects = Subject::orderBy('code')->get();
        $this->rooms = Room::orderBy('name')->get();
        
        if ($exam && $exam->exists) {
            // Mode EDIT
            $this->exam = $exam;
            $this->examId = $exam->id;
            $this->subject_id = $exam->subject_id;
            $this->room_id = $exam->room_id;
            
            $this->start_time = \Carbon\Carbon::parse($exam->start_time)->format('Y-m-d\TH:i');
            $this->end_time = \Carbon\Carbon::parse($exam->end_time)->format('Y-m-d\TH:i');
        }
    }

    // VALIDASI 
    protected function rules()
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time', 
        ];
    }
    
    // Opsi: Validasi real-time
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    //  FUNGSI SIMPAN/UPDATE 
    public function save()
    {
        $this->validate();

        $startDateTime = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $this->start_time);
        $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $this->end_time);

        $data = [
            'subject_id' => $this->subject_id,
            'exam_date' => $startDateTime->toDateString(),
            'start_time' => $startDateTime->toTimeString(),
            'end_time' => $endDateTime->toTimeString(),
        ];

        if ($this->examId) {
            $this->exam->update($data);
            $message = 'Jadwal Ujian berhasil diperbarui!';
        } else {
            Exam::create($data);
            $message = 'Jadwal Ujian berhasil ditambahkan!';
        }

        return redirect()->route('admin.exams.index')->with('success', $message);
    }

    public function render()
    {
        return view('livewire.admin.exam-form');
    }
}