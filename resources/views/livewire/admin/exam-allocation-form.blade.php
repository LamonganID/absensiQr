<flux:container>
    {{-- Form Header --}}
    <div class="mb-6">
        <flux:heading size="lg">Alokasi Peserta Ujian Massal</flux:heading>
        <flux:subheading>Pilih jadwal dan masukkan daftar NIM peserta yang berhak mengikuti ujian.</flux:subheading>
    </div>

    {{-- Success Message --}}
    @if ($successMessage)
        <flux:callout variant="success" class="mb-6">
            <p class="font-bold">Sukses!</p>
            <p class="text-sm mt-1">{!! nl2br(e($successMessage)) !!}</p>
        </flux:callout>
    @endif

    {{-- Error Message --}}
    @if ($errorMessage)
        <flux:callout variant="danger" class="mb-6">
            <p class="font-bold">Gagal!</p>
            <p class="text-sm mt-1">{!! nl2br(e($errorMessage)) !!}</p>
        </flux:callout>
    @endif

    <form wire:submit.prevent="allocate" class="space-y-6">

        {{-- Dropdown Jadwal Ujian --}}
        <flux:field>
            <flux:label>Pilih Jadwal Ujian</flux:label>
            <flux:select wire:model.defer="exam_id" placeholder="-- Pilih Jadwal (Matkul | Ruang | Waktu) --">
                <option value="">-- Pilih Jadwal (Matkul | Ruang | Waktu) --</option>
                @foreach ($exams as $exam)
                    <option value="{{ $exam->id }}">
                        {{ $exam->subject->code }} - {{ $exam->subject->name }} |
                        {{ $exam->examAllocations->first()?->room?->name ?? 'N/A' }} |
                        {{ \Carbon\Carbon::parse($exam->start_time)->format('d/m H:i') }}
                    </option>
                @endforeach
            </flux:select>
            @error('exam_id') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Dropdown Ruangan --}}
        <flux:field>
            <flux:label>Pilih Ruangan</flux:label>
            <flux:select wire:model.defer="room_id" placeholder="-- Pilih Ruangan --">
                <option value="">-- Pilih Ruangan --</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
                @endforeach
            </flux:select>
            @error('room_id') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Input Daftar NIM --}}
        <flux:field>
            <flux:label>Daftar NIM Peserta</flux:label>
            <flux:textarea wire:model.defer="nim_list" rows="10" placeholder="Masukkan daftar NIM, dipisahkan oleh baris baru, koma, atau spasi.&#10;Contoh:&#10;12345678&#10;12345679&#10;12345680, 12345681"></flux:textarea>
            @error('nim_list') <flux:error>{{ $message }}</flux:error> @enderror
            <flux:description>NIM yang tidak ditemukan di tabel `users` akan diabaikan.</flux:description>
        </flux:field>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <flux:button type="submit" wire:loading.attr="disabled" variant="primary">
                <span wire:loading wire:target="allocate" class="mr-2">Memproses Alokasi...</span>
                <span wire:loading.remove wire:target="allocate">Alokasikan Peserta</span>
            </flux:button>

            <flux:button href="{{ route('admin.exams.index') }}" variant="ghost">
                Kembali ke Jadwal
            </flux:button>
        </div>
    </form>
</flux:container>
