<?php

namespace App\Livewire\Admin\Subject;

use App\Models\Subject;
use Livewire\Component;

class Index extends Component
{
    public function delete($subjectId)
    {
        $subject = Subject::find($subjectId);
        if ($subject) {
            $subject->delete();
            session()->flash('success', 'Mata Kuliah berhasil dihapus!');
        }
    }
    public function render()
    {
        $subjects=Subject::latest()->paginate(10);
        return view('livewire.admin.subject.index', compact('subjects'));
    }
}
