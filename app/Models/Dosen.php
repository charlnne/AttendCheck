<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'dosenName'
    ];

    // public function classes()
    // {
    //     return $this->belongsToMany(Classes::class, 'class_dosen', 'dosen_id', 'classes_id');
    // }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_dosen', 'dosen_id', 'subject_id');
    }
}