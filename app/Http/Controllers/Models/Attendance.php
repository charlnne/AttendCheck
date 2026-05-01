<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'statusAbsen',
        'score',
        'join_id',
        'meet_id'
    ];

    public function join()
    {
        return $this->belongsTo(Join::class);
    }

    public function meet()
    {
        return $this->belongsTo(Meet::class);
    }
}