<flux:container>
    {{-- Form Header --}}
    <div class="mb-6">
        <flux:heading size="lg">
            {{ $subjectId ? 'Edit Data Mata Kuliah' : 'Input Mata Kuliah Baru' }}
        </flux:heading>
        <flux:subheading>Masukkan kode dan nama mata kuliah yang akan diujikan.</flux:subheading>
    </div>

    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Input Kode Mata Kuliah --}}
        <flux:field>
            <flux:label>Kode Mata Kuliah (Contoh: SI401)</flux:label>
            <flux:input type="text" wire:model.defer="code" placeholder="SIXXX" />
            @error('code') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Input Nama Mata Kuliah --}}
        <flux:field>
            <flux:label>Nama Mata Kuliah (Contoh: Basis Data)</flux:label>
            <flux:input type="text" wire:model.defer="name" placeholder="Nama Mata Kuliah Lengkap" />
            @error('name') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Input Semester --}}
        <flux:field>
            <flux:label>Semester</flux:label>
            <flux:input type="number" wire:model.defer="semester" placeholder="1-8" min="1" max="8" />
            @error('semester') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <flux:button type="submit" wire:loading.attr="disabled" variant="primary">
                <span wire:loading wire:target="save" class="mr-2">...</span>
                {{ $subjectId ? 'Simpan Perubahan' : 'Buat Mata Kuliah' }}
            </flux:button>

            <flux:button href="{{ route('admin.subjects.index') }}" variant="ghost">
                Batal
            </flux:button>
        </div>
    </form>
</flux:container>
