<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    /** @use HasFactory<\Database\Factories\ExamFactory> */
    use HasFactory;
    protected $guarded = ['id'];
    protected $fillable = [
        'subject_id',
        'examp_date',
        'start_time',
        'end_time',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function examAllocations()
    {
        return $this->hasMany(examAllocation::class);
    }

    public function allocatedUsers()
    {
        return $this->belongsToMany(User::class, 'exam_allocations', 'exam_id', 'mahasiswa_id');
    }
}
