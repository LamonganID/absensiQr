<div class="max-w-4xl">
    {{-- Form Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Alokasi Peserta Ujian Massal</h2>
        <p class="text-sm text-gray-500">Pilih jadwal dan masukkan daftar NIM peserta yang berhak mengikuti ujian.</p>
    </div>

    {{-- Pesan Status --}}
    @if ($successMessage)
        <div class="p-4 mb-6 rounded-lg bg-green-100 text-green-800" role="alert">
            <p class="font-bold">Sukses!</p>
            <p class="text-sm mt-1">{!! nl2br(e($successMessage)) !!}</p>
        </div>
    @endif
    @if ($errorMessage)
        <div class="p-4 mb-6 rounded-lg bg-red-100 text-red-800" role="alert">
            <p class="font-bold">Gagal!</p>
            <p class="text-sm mt-1">{!! nl2br(e($errorMessage)) !!}</p>
        </div>
    @endif

    <form wire:submit.prevent="allocate" class="space-y-6">

        {{-- Dropdown Jadwal Ujian --}}
        <div class="space-y-1">
            <label for="exam_id" class="block text-sm font-medium text-gray-700">Pilih Jadwal Ujian</label>
            <select id="exam_id"
                    wire:model.defer="exam_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">-- Pilih Jadwal (Matkul | Ruang | Waktu) --</option>
                @foreach ($exams as $exam)
                    <option value="{{ $exam->id }}">
                        {{ $exam->subject->code }} - {{ $exam->subject->name }} |
                        {{ $exam->examAllocations->first()?->room?->name ?? 'N/A' }} |
                        {{ \Carbon\Carbon::parse($exam->start_time)->format('d/m H:i') }}
                    </option>
                @endforeach
            </select>
            @error('exam_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Dropdown Ruangan --}}
        <div class="space-y-1">
            <label for="room_id" class="block text-sm font-medium text-gray-700">Pilih Ruangan</label>
            <select id="room_id"
                    wire:model.defer="room_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">-- Pilih Ruangan --</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
                @endforeach
            </select>
            @error('room_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Input Daftar NIM --}}
        <div class="space-y-1">
            <label for="nim_list" class="block text-sm font-medium text-gray-700">Daftar NIM Peserta</label>
            <textarea id="nim_list" 
                      wire:model.defer="nim_list"
                      rows="10"
                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                      placeholder="Masukkan daftar NIM, dipisahkan oleh baris baru, koma, atau spasi.&#10;Contoh:&#10;12345678&#10;12345679&#10;12345680, 12345681"></textarea>
            @error('nim_list') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            <p class="text-xs text-gray-500 mt-1">NIM yang tidak ditemukan di tabel `users` akan diabaikan.</p>
        </div>

        {{-- Action Button --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50">
                <span wire:loading wire:target="allocate" class="mr-2">Memproses Alokasi...</span>
                <span wire:loading.remove wire:target="allocate">Alokasikan Peserta</span>
            </button>

            <a href="{{ route('admin.exams.index') }}" 
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                Kembali ke Jadwal
            </a>
        </div>
    </form>
</div>