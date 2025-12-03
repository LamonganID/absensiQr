<div>
    <flux:container>
        {{-- Form Header --}}
        <div class="mb-6">
            <flux:heading size="lg">
                {{ $examId ? 'Edit Jadwal Ujian' : 'Buat Jadwal Ujian Baru' }}
            </flux:heading>
            <flux:subheading>
                Tentukan mata kuliah, ruangan, serta rentang waktu pelaksanaan ujian.
            </flux:subheading>
        </div>

        <form wire:submit.prevent="save" class="space-y-6">

            {{-- Dropdown Mata Kuliah --}}
            <flux:field>
                <flux:label>Mata Kuliah</flux:label>
                <flux:select wire:model.defer="subject_id" placeholder="-- Pilih Mata Kuliah --">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->code }} - {{ $subject->name }}</option>
                    @endforeach
                </flux:select>
                @error('subject_id') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            {{-- Dropdown Ruangan --}}
            <flux:field>
                <flux:label>Ruangan Ujian</flux:label>
                <flux:select wire:model.defer="room_id" placeholder="-- Pilih Ruangan --">
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
                    @endforeach
                </flux:select>
                @error('room_id') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            {{-- Waktu Mulai & Selesai (Side-by-Side) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Waktu Mulai --}}
                <flux:field>
                    <flux:label>Waktu Mulai Ujian</flux:label>
                    <flux:input type="datetime-local" wire:model.defer="start_time" />
                    @error('start_time') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                {{-- Waktu Selesai --}}
                <flux:field>
                    <flux:label>Waktu Selesai Ujian</flux:label>
                    <flux:input type="datetime-local" wire:model.defer="end_time" />
                    @error('end_time') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <flux:button type="submit" wire:loading.attr="disabled" variant="primary">
                    <span wire:loading wire:target="save" class="mr-2">...</span>
                    {{ $examId ? 'Simpan Perubahan Jadwal' : 'Buat Jadwal Ujian' }}
                </flux:button>

                <flux:button href="{{ route('admin.exams.index') }}" variant="ghost">
                    Batal
                </flux:button>
            </div>
        </form>
    </flux:container>
</div>