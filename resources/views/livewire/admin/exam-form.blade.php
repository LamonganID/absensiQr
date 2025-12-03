<div class="max-w-4xl">
    {{-- Form Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ $examId ? 'Edit Jadwal Ujian' : 'Buat Jadwal Ujian Baru' }}
        </h2>
        <p class="text-sm text-gray-500">Tentukan mata kuliah, ruangan, serta rentang waktu pelaksanaan ujian.</p>
    </div>

    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Dropdown Mata Kuliah --}}
        <div class="space-y-1">
            <label for="subject_id" class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
            <select id="subject_id" 
                    wire:model.defer="subject_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->code }} - {{ $subject->name }}</option>
                @endforeach
            </select>
            @error('subject_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Dropdown Ruangan --}}
        <div class="space-y-1">
            <label for="room_id" class="block text-sm font-medium text-gray-700">Ruangan Ujian</label>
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

        {{-- Waktu Mulai & Selesai (Side-by-Side) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Waktu Mulai --}}
            <div class="space-y-1">
                <label for="start_time" class="block text-sm font-medium text-gray-700">Waktu Mulai Ujian</label>
                {{-- Gunakan input type datetime-local untuk UX yang lebih baik --}}
                <input type="datetime-local" 
                       id="start_time" 
                       wire:model.defer="start_time"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                @error('start_time') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>

            {{-- Waktu Selesai --}}
            <div class="space-y-1">
                <label for="end_time" class="block text-sm font-medium text-gray-700">Waktu Selesai Ujian</label>
                <input type="datetime-local" 
                       id="end_time" 
                       wire:model.defer="end_time"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                @error('end_time') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>


        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                <span wire:loading wire:target="save" class="mr-2">...</span>
                {{ $examId ? 'Simpan Perubahan Jadwal' : 'Buat Jadwal Ujian' }}
            </button>

            <a href="{{ route('exams.index') }}"
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                Batal
            </a>
        </div>
    </form>
</div>