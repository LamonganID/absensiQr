<?php

namespace App\Livewire\admin\Rooms;

use Livewire\Component;
use App\Models\Room;
use Livewire\WithPagination;

class Index extends Component
{
    public $perPage = 10;

    public function delete($roomId)
    {
        $room = Room::find($roomId);
        if ($room) {
            $room->delete();
            session()->flash('success', 'Ruangan berhasil dihapus!');
        }
    }

    public function render()
    {
        return view('livewire.admin.rooms.index', [
            'rooms' => Room::latest()->paginate($this->perPage)
        ]);
    }
}
