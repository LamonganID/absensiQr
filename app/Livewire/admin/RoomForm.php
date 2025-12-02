<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Room;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class RoomForm extends Component
{
    // Properti untuk menampung input form
    public $roomId;
    public $name = '';
    public $capacity;
    public $regenerate_qr = false;
    
    // Properti untuk menampung objek Room jika sedang dalam mode Edit
    public $room;
    
    // Properti untuk modal success & preview QR
    public $showSuccessModal = false;
    public $successMessage = '';
    public $qrToken = '';

    // --- 1. SET PROPERTI DARI URL (saat mode Edit) ---
    public function mount(Room $room = null)
    {
        // Pastikan objek Room yang diterima valid
        if ($room && $room->exists) {
            // Jika objek Room ada, kita berada di mode EDIT
            $this->room = $room;
            $this->roomId = $room->id;
            $this->name = $room->name;
            $this->capacity = $room->capacity;
        }
    }

    // --- 2. VALIDASI REAL-TIME ---
    protected function rules()
    {
        return [
            // Validasi unik, mengabaikan ID Room saat ini jika sedang Edit
            'name' => [
                'required', 
                'string', 
                Rule::unique('rooms', 'name')->ignore($this->roomId),
            ],
            'capacity' => 'nullable|integer|min:1',
        ];
    }
    
    // Dipanggil setiap kali properti berubah (opsional, untuk UX)
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    // --- 3. FUNGSI SIMPAN/UPDATE ---
    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'capacity' => $this->capacity,
        ];

        if ($this->roomId) {
            // MODE UPDATE
            
            // Logika Regenerasi QR
            if ($this->regenerate_qr) {
                // Generate token acak baru
                $data['active_qr_token'] = Str::random(30);
                $this->successMessage = 'Ruangan dan QR Code berhasil diperbarui!';
            } else {
                $this->successMessage = 'Ruangan berhasil diperbarui!';
            }

            $this->room->update($data);
            $this->qrToken = $this->room->active_qr_token;
        } else {
            // MODE CREATE
            // Generate token acak untuk ruangan baru
            $data['active_qr_token'] = Str::random(30);
            $room = Room::create($data);
            $this->qrToken = $room->active_qr_token;
            $this->successMessage = 'Ruangan berhasil ditambahkan!';
        }

        // Tampilkan modal success dengan preview QR
        $this->showSuccessModal = true;
        
        // Redirect otomatis setelah 3 detik
        $this->redirectAfterDelay();
    }
    
    // --- 4. FUNGSI REDIRECT DENGAN DELAY ---
    public function redirectAfterDelay()
    {
        $this->dispatch('redirect-after-delay');
    }

    public function render()
    {
        return view('livewire.admin.room-form');
    }
}