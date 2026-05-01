<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'day',
        'startTime',
        'endTime'
    ];

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'class_schedule', 'schedule_id', 'classes_id');
    }
}