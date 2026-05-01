<?php

namespace App\Http\Controllers;

use App\Models\Meet;
use Illuminate\Http\Request;


class MeetController extends Controller
{
    public function show($id)
    {
        $meet = Meet::with(['classes.subject.dosens', 'classes.students.joins.attendances'])->findOrFail($id);
        $students = $meet->classes->students;
        $attendances = $meet->attendances;

        return view('meetings.detail', compact('meet', 'students', 'attendances'));
    }
}