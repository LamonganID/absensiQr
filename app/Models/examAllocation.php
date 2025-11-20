<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class examAllocation extends Model
{
    /** @use HasFactory<\Database\Factories\ExamAllocationFactory> */
    use HasFactory;
    protected $guarded = ['id'];
    protected $fillable = [
        'exam_id',
        'mahasiswa_id',
        'room_id',
        'status',
    ];
}
