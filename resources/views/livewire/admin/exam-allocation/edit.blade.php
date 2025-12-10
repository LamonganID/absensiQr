<flux:container>
{{-- Form Header --}}
    <div class="mb-6 border-b pb-4">
        <flux:heading size="lg">Edit Alokasi: {{ $user_name }}</flux:heading>
        <flux:subheading>Ubah jadwal ujian atau ruangan untuk peserta dengan NIM: {{ $user_nim }}.</flux:subheading>
    </div>

{{-- Pesan Status (jika ada) --}}
    @if (session()->has('success'))
        <flux:callout variant="success" class="mb-6">
            <p class="font-bold">Sukses!</p>
            <p class="text-sm mt-1">{{ session('success') }}</p>
        </flux:callout>
    @endif

    @if (session()->has('error'))
        <flux:callout variant="danger" class="mb-6">
            <p class="font-bold">Gagal!</p>
            <p class="text-sm mt-1">{{ session('error') }}</p>
        </flux:callout>
    @endif

    <form wire:submit.prevent="update" class="space-y-6">

        {{-- Dropdown Jadwal Ujian --}}
        <flux:field>
            <flux:label>Jadwal Ujian Baru</flux:label>
            <flux:select wire:model.defer="exam_id" placeholder="-- Pilih Jadwal (Matkul | Waktu) --">
                <option value="">-- Pilih Jadwal (Matkul | Waktu) --</option>
                @foreach ($exams as $exam)
                    <option value="{{ $exam->id }}">
                        {{ $exam->subject->code }} - {{ $exam->subject->name }} | 
                        {{ \Carbon\Carbon::parse($exam->start_time)->format('d/m H:i') }}
                    </option>
                @endforeach
            </flux:select>
            @error('exam_id') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Dropdown Ruangan --}}
        <flux:field>
            <flux:label>Ruangan Baru</flux:label>
            <flux:select wire:model.defer="room_id" placeholder="-- Pilih Ruangan --">
                <option value="">-- Pilih Ruangan --</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
                @endforeach
            </flux:select>
            @error('room_id') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>
        
        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <flux:button type="submit" wire:loading.attr="disabled" variant="primary">
                <span wire:loading wire:target="update" class="mr-2">Menyimpan...</span>
                <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
            </flux:button>

            <flux:button href="{{ route('admin.exam-allocations.index') }}" wire:navigate variant="ghost">
                Kembali
            </flux:button>
        </div>
    </form>
</flux:container>