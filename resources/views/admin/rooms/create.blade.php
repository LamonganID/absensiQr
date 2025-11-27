<x-layouts.app.sidebar title="Tambah Ruangan Ujian">
    <flux:main>
        <div class="mb-4">
            <button type="button" class="btn btn-primary" onclick="document.querySelector('form').submit()">
                Create
            </button>
        </div>
        {{-- Panggil komponen Livewire RoomForm --}}
        @livewire('admin.room-form')
    </flux:main>
</x-layouts.app.sidebar>
