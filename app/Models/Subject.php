<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'subjectName',
        'semester'
    ];

    public function classes()
    {
        return $this->hasMany(Classes::class);
    }

    public function dosens()
    {
        return $this->belongsToMany(Dosen::class, 'subject_dosen', 'subject_id', 'dosen_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'joins', 'subject_id', 'student_id');
    }
}