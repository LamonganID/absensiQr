<?php

namespace App\Livewire\Proctor;

use App\Models\Room;

use Livewire\Component;
use Illuminate\Support\Str;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;

class ExamQr extends Component
{
    public $roomId;
    public $qrToken;
    public $selectedRoomName;
    public $qrCodeImage; // Variabel baru untuk menyimpan gambar Base64

    public function getRoomsProperty()
    {
        return Room::all();
    }

    public function generateQr()
    {
        $this->validate(['roomId' => 'required']);

        // 1. Buat Token
        $token = 'ROOM-' . $this->roomId . '-' . Str::random(8) . '-' . time();

        // 2. Simpan ke DB
        $room = Room::find($this->roomId);
        $room->update(['active_qr_token' => $token]);

        $this->qrToken = $token;
        $this->selectedRoomName = $room->name;

        // 3. GENERATE QR CODE (Pakai Endroid)
        $result = Builder::create()
            ->writer(new PngWriter())
            ->writerOptions([])
            ->data($token) // Isi data QR
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High) // Koreksi error tinggi
            ->size(300) // Ukuran
            ->margin(10)
            ->build();

        // Ubah jadi Base64 agar bisa tampil di HTML
        $this->qrCodeImage = $result->getDataUri();
    }
    public function render()
    {
        return view('livewire.proctor.exam-qr');
    }
}
