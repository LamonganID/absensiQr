<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\examAllocation;

class ExamAllocationController extends Controller
{
    public function create()
    {
        return view('admin.exam-allocation.create');
    }

    // public function edit(examAllocation $examAllocation)
    // {
    //     return view('admin.exam-allocation.edit', compact('examAllocation'));
    // }

}
