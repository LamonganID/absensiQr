<?php

namespace App\Livewire\Proctor;

use App\Models\Room;
use Livewire\Component;
use Illuminate\Support\Str;

// --- IMPORT YANG BARU (SESUAI VERSI 5) ---
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel; 
// -----------------------------------------

class ExamQr extends Component
{
    public $roomId = ''; 
    public $qrToken = '';
    public $selectedRoomName = '';
    public $qrImageBase64 = null;

    public function getRoomsProperty()
    {
        return Room::all();
    }

    public function generateQr()
    {
        $this->validate([
            'roomId' => 'required|exists:rooms,id'
        ]);

        // 1. Buat Token Unik
        $token = 'ROOM-' . $this->roomId . '-' . Str::upper(Str::random(6)) . '-' . time();

        // 2. Simpan Token ke Database
        $room = Room::find($this->roomId);
        $room->update(['active_qr_token' => $token]);

        $this->qrToken = $token;
        $this->selectedRoomName = $room->name;

        // --- LOGIC BARU (GENERATING QR) ---
        
        // A. Setup QR Code (Data & Tampilan)
        // Kita gunakan Named Arguments (fitur PHP 8+) agar lebih jelas
        $qrCode = new QrCode(
            data: $token,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        // B. Setup Writer (Pencetak Gambar PNG)
        $writer = new PngWriter();

        // C. Tulis QR Code jadi hasil result
        $result = $writer->write($qrCode);

        // D. Ambil Data URI (Base64)
        $this->qrImageBase64 = $result->getDataUri();
    }

    public function render()
    {
        return view('livewire.proctor.exam-qr');
    }
}