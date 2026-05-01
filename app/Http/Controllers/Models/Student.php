<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
       'studentName'
    ];

    public function joins()
    {
        return $this->hasMany(Join::class);
    }

    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'joins', 'student_id', 'classes_id');
    }
}
