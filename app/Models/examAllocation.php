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

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
