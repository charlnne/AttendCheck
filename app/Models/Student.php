<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'studentName',
        'studentNumber'
    ];

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'joins');
    }

    // public function joins()
    // {
    //     return $this->hasMany(Join::class);
    // }


    public function joins()
    {
        return $this->hasMany(Join::class, 'student_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'joins', 'student_id', 'subject_id');
    }
}