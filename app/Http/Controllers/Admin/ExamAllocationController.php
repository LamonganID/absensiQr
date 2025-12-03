<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExamAllocationController extends Controller
{
    /**
     * Menampilkan form alokasi massal (Create/Input)
     */
    public function create()
    {
        return view('admin.exam-allocations.create');
    }
    
}