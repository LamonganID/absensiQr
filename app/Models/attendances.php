<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attendances extends Model
{
    /** @use HasFactory<\Database\Factories\AttendancesFactory> */
    use HasFactory;
    protected $guarded = ['id'];
    protected $fillable = [
        'scanned_at',
        'exam_allocation_id',
        'device_uuid',
        'latitude',
        'longitude',
    ];
}
