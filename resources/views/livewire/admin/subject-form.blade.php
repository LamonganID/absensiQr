<div class="max-w-4xl">
    {{-- Form Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ $subjectId ? 'Edit Data Mata Kuliah' : 'Input Mata Kuliah Baru' }}
        </h2>
        <p class="text-sm text-gray-500">Masukkan kode dan nama mata kuliah yang akan diujikan.</p>
    </div>

    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Input Kode Mata Kuliah --}}
        <div class="space-y-1">
            <label for="code" class="block text-sm font-medium text-gray-700">Kode Mata Kuliah (Contoh: SI401)</label>
            <input type="text" 
                   id="code" 
                   wire:model.defer="code"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                   placeholder="SIXXX">
            @error('code') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Input Nama Mata Kuliah --}}
        <div class="space-y-1">
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Mata Kuliah (Contoh: Basis Data)</label>
            <input type="text"
                   id="name"
                   wire:model.defer="name"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                   placeholder="Nama Mata Kuliah Lengkap">
            @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Input Semester --}}
        <div class="space-y-1">
            <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
            <input type="number"
                   id="semester"
                   wire:model.defer="semester"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                   placeholder="1-8"
                   min="1"
                   max="8">
            @error('semester') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50">
                <span wire:loading wire:target="save" class="mr-2">...</span>
                {{ $subjectId ? 'Simpan Perubahan' : 'Buat Mata Kuliah' }}
            </button>

            <a href="{{ route('admin.subjects.index') }}" 
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                Batal
            </a>
        </div>
    </form>
</div>