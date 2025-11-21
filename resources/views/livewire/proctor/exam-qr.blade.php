{{-- Area Tampilan QR --}}
@if($qrToken && $qrCodeImage)
    <div class="text-center border-t pt-6">
        <h3 class="text-xl font-semibold text-blue-600 mb-2">
            Scan QR Code - {{ $selectedRoomName }}
        </h3>
        
        <div class="flex justify-center mb-4">
            {{-- Tampilkan sebagai gambar biasa --}}
            <img src="{{ $qrCodeImage }}" alt="QR Code Absensi" class="border rounded p-2 shadow-sm">
        </div>

        <p class="text-sm text-gray-500 mb-4">
            QR Token: {{ $qrToken }}
        </p>

        <button wire:click="generateQr" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            🔄 Refresh QR Code
        </button>
    </div>
@else
{{-- ...kode else... --}}