<?php

namespace App\Http\Controllers\Admin;

use App\Models\Room;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RoomController extends Controller
{
    //
    public function create()
    {
        // Cukup tampilkan view yang memuat komponen Livewire
        return view('admin.rooms.create');
    }

    public function edit(Room $room)
    {
        // Kirim objek $room ke view
        return view('admin.rooms.edit', compact('room'));
    }
}
