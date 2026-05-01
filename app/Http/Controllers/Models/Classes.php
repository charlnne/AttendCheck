<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory;

    protected $fillable = [
        'className',
        'year',
        'subject_id'
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'joins', 'classes_id', 'student_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function dosens()
    {
        return $this->belongsToMany(Dosen::class, 'class_dosen', 'classes_id', 'dosen_id');
    }

    public function schedules()
    {
        return $this->belongsToMany(Schedule::class, 'class_schedule', 'classes_id', 'schedule_id');
    }

    public function meets()
    {
        return $this->hasMany(Meet::class);
    }
}