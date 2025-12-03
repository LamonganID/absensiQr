<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Subject; // Pastikan model Subject sudah di-import
use Illuminate\Validation\Rule;

class SubjectForm extends Component
{
    // Properti untuk menampung input form
    public $subjectId;
    public $code = ''; // Kode mata kuliah (Contoh: SI401)
    public $name = ''; // Nama mata kuliah (Contoh: Basis Data)
    public $semester = ''; // Semester mata kuliah

    // Properti untuk menampung objek Subject jika sedang dalam mode Edit
    public $subject;

    // --- 1. SET PROPERTI (Mount) ---
    public function mount(Subject $subject = null)
    {
        if ($subject && $subject->exists) {
            // Mode EDIT
            $this->subject = $subject;
            $this->subjectId = $subject->id;
            $this->code = $subject->code;
            $this->name = $subject->name;
            $this->semester = $subject->semester;
        }
    }

    // --- 2. VALIDASI ---
    protected function rules()
    {
        return [
            // Kode harus unik, mengabaikan ID saat ini jika mode Edit
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')->ignore($this->subjectId),
            ],
            'name' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:8',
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
            'code' => strtoupper($this->code), // Simpan kode dalam huruf besar
            'name' => $this->name,
            'semester' => $this->semester,
        ];

        if ($this->subjectId) {
            // MODE UPDATE
            $this->subject->update($data);
            $message = 'Mata Kuliah berhasil diperbarui!';
        } else {
            // MODE CREATE
            Subject::create($data);
            $message = 'Mata Kuliah berhasil ditambahkan!';
        }

        // Redirect ke halaman index Mata Kuliah
        return redirect()->route('subject.index')->with('success', $message);
    }

    public function render()
    {
        return view('livewire.admin.subject-form');
    }
}