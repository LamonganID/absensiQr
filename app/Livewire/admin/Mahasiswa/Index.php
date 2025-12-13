<?php

namespace App\Livewire\Admin\Mahasiswa;

use App\Models\User;
use Livewire\Component;
use Barryvdh\DomPDF\Facades\PDF;

class Index extends Component
{
    public $search = '';
    public $perPage = 10;
    public $name;
    public $email;
    public $nim_nip;
    public $address;
    public $phone;
    public $semester;

    public function exportPDF()
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        $pdf = PDF::loadView('pdf.mahasiswa', compact('mahasiswa'));
        return response()->streamDownload(fn () => print($pdf->output()), 'mahasiswa.pdf');
    }
    public function mount()
    {
        //
    }
    public function render()
    {
        $users = User::where('role', 'mahasiswa')->latest()->paginate(10);
        return view('livewire.admin.mahasiswa.index', compact('users'));
    }

    public function delete($id)
    {
        User::find($id)->delete();
        session()->flash('message', 'Mahasiswa deleted successfully.');
    }
}
