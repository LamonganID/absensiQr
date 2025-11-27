<x-layouts.app.sidebar title="Edit Ruangan: {{ $room->name }}">
    <flux:main>
        {{-- Panggil komponen Livewire RoomForm dan kirim objek $room --}}
        @livewire('admin.room-form', ['room' => $room])
    </flux:main>
</x-layouts.app.sidebar>