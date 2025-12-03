<div class="">
    <div class="mb-4">
        <a href="{{ route('admin.rooms.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Create New Room
        </a>
    </div>
    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-700">
                <th class="border border-gray-300 px-4 py-2">Name</th>
                <th class="border border-gray-300 px-4 py-2">Capacity</th>
                <th class="border border-gray-300 px-4 py-2">Status</th>
                <th class="border border-gray-300 px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ( $rooms as $room )
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 px-4 py-2">{{ $room->name }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $room->capacity }}</td>
                    <td class="border border-gray-300 px-4 py-2 {{ $room->active_qr_token ? 'text-green-600' : 'text-red-600' }}">
                        {{ $room->active_qr_token ? 'active' : 'tidak active' }}
                    </td>
                    <td class="border border-gray-300 px-4 py-2">
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Edit
                        </a>
                        <button wire:click="delete({{ $room->id }})" wire:confirm="Apakah Anda yakin ingin menghapus ruangan ini?" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $rooms->links() }}
</div>
