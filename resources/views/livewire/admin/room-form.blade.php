<div class="max-w-4xl">
    {{-- Form Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ $roomId ? 'Edit Ruangan: ' . $name : 'Tambah Ruangan Baru' }}
        </h2>
        <p class="text-sm text-gray-500">Tentukan nama dan kapasitas ruangan untuk ujian.</p>
    </div>

    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Nama Ruangan --}}
        <flux:input wire:model.defer="name" label="Nama Ruangan (Contoh: A301)" type="text" required />

        {{-- Kapasitas --}}
        <flux:input wire:model.defer="capacity" label="Kapasitas (Opsional)" type="number" />

        @if ($roomId)
            <hr class="my-4">
            {{-- Bagian ini hanya muncul saat mode EDIT --}}
            <p class="text-sm text-gray-700">Token QR Aktif Saat Ini: <strong>{{ $room->active_qr_token }}</strong></p>

            {{-- Tambahan: Tampilkan Gambar QR Code --}}
            @if ($room->active_qr_token)
                <div class="mb-4 p-3 border d-inline-block bg-white rounded-lg shadow-inner">
                    {{-- Asumsi simple-qrcode sudah terinstal --}}
                    @php
                        $qrCode = new \Endroid\QrCode\QrCode($room->active_qr_token, size: 150);
                        $result = (new \Endroid\QrCode\Writer\PngWriter())->write($qrCode)->getDataUri();
                    @endphp
                    <img src="{{ $result }}" alt="QR Code" style="width: 150px; height: 150px;" />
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

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <flux:button type="submit" wire:loading.attr="disabled" variant="primary">
                <span wire:loading wire:target="save" class="mr-2">...</span>
                {{ $roomId ? 'Update Ruangan' : 'Simpan Ruangan' }}
            </flux:button>

            <flux:button href="{{ route('admin.rooms.index') }}" variant="outline">
                Batal
            </flux:button>
        </div>
    </form>

    {{-- Modal Success dengan Preview QR --}}
    @if ($showSuccessModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:key="success-modal">
            <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full mx-4">
                <div class="text-center">
                    {{-- Icon Checkmark --}}
                    <div class="flex justify-center mb-4">
                        <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>

                    {{-- Success Message --}}
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Berhasil!</h3>
                    <p class="text-gray-600 mb-4">{{ $successMessage }}</p>

                    {{-- QR Code Preview --}}
                    @if ($qrToken)
                        <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-xs text-gray-600 mb-2">Token QR:</p>
                            <p class="text-sm font-mono font-bold text-gray-900 mb-3 break-all">{{ $qrToken }}</p>
                            <div class="flex justify-center bg-white p-2 rounded">
                                @php
                                    $qrCode = new \Endroid\QrCode\QrCode($qrToken, size: 120);
                                    $result = (new \Endroid\QrCode\Writer\PngWriter())->write($qrCode)->getDataUri();
                                @endphp
                                <img src="{{ $result }}" alt="QR Code" style="width: 120px; height: 120px;" />
                            </div>
                        </div>
                    @endif

                    {{-- Info: Auto Redirect --}}
                    <p class="text-xs text-gray-500 mb-4">Anda akan dialihkan dalam 3 detik...</p>

                    {{-- Tombol Manual Redirect --}}
                    <a href="{{ route('admin.rooms.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition duration-150 ease-in-out">
                        Kembali ke Daftar Ruangan
                    </a>
                </div>
            </div>
        </div>

        {{-- JavaScript untuk Auto-Redirect setelah 3 detik --}}
        <script>
            setTimeout(() => {
                window.location.href = '{{ route("admin.rooms.index") }}';
            }, 3000);
        </script>
    @endif
</div>