<?php

namespace App\Livewire\Admin\Exam;

use App\Models\Exam;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $exams=Exam::latest()->paginate(10);
        return view('livewire.admin.exam.index', compact('exams'));
    }

    public function delete($id)
    {
        Exam::find($id)->delete();
        session()->flash('message', 'Exam deleted successfully.');
    }
}
