<?php

namespace App\Livewire\Admin\ExamAllocation;

use App\Models\Exam;
use App\Models\Room;
use App\Models\examAllocation;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

class Edit extends Component
{
    // Properti utama untuk menampung model yang dilewatkan
    public examAllocation $examAllocation;

    // Properti untuk input form
    public $mahasiswa_id;
    public $user_name;
    public $user_nim;
    public $exam_id;
    public $room_id; 
    public $exams = [];
    public $rooms = [];

    public function mount(examAllocation $examAllocation)
    {
        $this->examAllocation = $examAllocation;

        $this->exams = Exam::with(['subject'])
                           ->orderBy('start_time', 'asc')
                           ->get();
        $this->rooms = Room::orderBy('name', 'asc')->get();

        $this->exam_id = $examAllocation->exam_id;
        $this->room_id = $examAllocation->room_id;

        $mahasiswa = $this->examAllocation->mahasiswa ?? DB::table('users')->where('id', $examAllocation->mahasiswa_id)->first();
        if ($mahasiswa) {
            $this->mahasiswa_id = $mahasiswa->id;
            $this->user_name = $mahasiswa->name;
            $this->user_nim = $mahasiswa->nim_nip;
        }
    }

    protected function rules()
    {
        return [
            'exam_id' => ['required', 'integer', Rule::exists('exams', 'id')],
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')],
        ];
    }

    public function update()
    {
        $this->validate();

        try {
            // DB::table('exam_allocations')
            examAllocation::query()
                ->where('id', $this->examAllocation->id)
                ->update([
                    'exam_id' => $this->exam_id,
                    'room_id' => $this->room_id,
                    'updated_at' => now(),
                ]);

            session()->flash('success', "Alokasi untuk {$this->user_name} berhasil diubah.");

            return $this->redirect(route('admin.exam-allocations.index'), navigate: true);

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan perubahan. Error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.exam-allocation.edit');
    }
}