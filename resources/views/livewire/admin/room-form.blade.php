<div class="max-w-7xl mx-auto p-4">
    {{-- Judul akan berubah tergantung mode CREATE atau EDIT --}}
    <h2 class="text-2xl font-bold mb-4">{{ $roomId ? 'Edit Ruangan: ' . $name : 'Tambah Ruangan Baru' }}</h2>

    {{-- Gunakan wire:submit.prevent untuk mencegah submit form standar dan memanggil fungsi save() --}}
    <form wire:submit.prevent="save" class="space-y-4">

        <div class="space-y-2">
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Ruangan (Contoh: A301)</label>
            {{-- Mengikat input ke properti $name --}}
            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="name" wire:model.defer="name">
            {{-- Menampilkan error validasi Livewire --}}
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-2">
            <label for="capacity" class="block text-sm font-medium text-gray-700">Kapasitas (Opsional)</label>
            {{-- Mengikat input ke properti $capacity --}}
            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="capacity" wire:model.defer="capacity">
            @error('capacity') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        @if ($roomId)
            <hr class="my-4">
            {{-- Bagian ini hanya muncul saat mode EDIT --}}
            <p class="text-sm text-gray-700">Token QR Aktif Saat Ini: <strong>{{ $room->active_qr_token }}</strong></p>

            {{-- Tambahan: Tampilkan Gambar QR Code --}}
            @if ($room->active_qr_token)
                <div class="mb-4 p-3 border d-inline-block bg-white rounded-lg shadow-inner">
                    {{-- Asumsi simple-qrcode sudah terinstal --}}
                    {!! QrCode::size(150)->generate($room->active_qr_token) !!}
                </div>
            @endif

            <div class="flex items-center">
                {{-- Mengikat checkbox ke properti $regenerate_qr --}}
                <input type="checkbox" class="mr-2 h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" id="regenerate_qr" wire:model.defer="regenerate_qr">
                <label class="text-sm font-medium text-red-600" for="regenerate_qr">
                    **Regenerasi QR Code** (Token lama akan kadaluarsa)
                </label>
            </div>
        @endif

        <div class="flex space-x-2 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150 ease-in-out" wire:loading.attr="disabled">
                <span wire:loading wire:target="save">Menyimpan...</span>
                <span wire:loading.remove wire:target="save">{{ $roomId ? 'Update Ruangan' : 'Simpan Ruangan' }}</span>
            </button>

            <a href="{{ route('rooms.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-md transition duration-150 ease-in-out">Batal</a>
        </div>
    </form>
</div>