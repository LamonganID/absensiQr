<div class="">
    <div class="mb-4">
        <a href="{{ route('rooms.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Create New Room
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ( $rooms as $room )
            <div class="bg-white shadow-md rounded-lg p-4">
                <h3 class="text-lg font-semibold mb-2 text-gray-700">{{ $room->name }}</h3>
                <p class="text-gray-600 mb-1">Kapasitas: {{ $room->capacity }}</p>
                <p class="text-sm {{ $room->active_qr_token ? 'text-green-600' : 'text-red-600' }}">
                    Status: {{ $room->active_qr_token ? 'active' : 'tidak active' }}
                </p>
                <div class="mt-4 flex space-x-2">
                    <a href="{{ route('rooms.edit', $room) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <button wire:click="delete({{ $room->id }})" wire:confirm="Apakah Anda yakin ingin menghapus ruangan ini?" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Delete
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>