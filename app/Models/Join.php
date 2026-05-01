<?php
// filepath: /c:/Visual Programming/alp_webdev/app/Models/Join.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Join extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'classes_id',
        'subject_id'
    ];

    // public function classes()
    // {
    //     return $this->hasMany(Classes::class);
    // }

    public function class()
    {
        return $this->belongsTo(Classes::class, 'classes_id');
    }
    // public function student()
    // {
    //     return $this->belongsTo(Student::class);
    // }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}