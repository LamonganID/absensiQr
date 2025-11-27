<?php

namespace App\Livewire\admin\Rooms;

use Livewire\Component;
use App\Models\Room;

class Index extends Component
{
    public $rooms;

    public function mount()
    {
        $this->rooms = Room::all();
    }

    public function delete($roomId)
    {
        $room = Room::find($roomId);
        if ($room) {
            $room->delete();
            $this->rooms = Room::all();
            session()->flash('success', 'Ruangan berhasil dihapus!');
        }
    }

    public function render()
    {
        return view('livewire.admin.rooms.index');
    }
}
