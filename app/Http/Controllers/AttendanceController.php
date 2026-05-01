<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classes;
use App\Models\Join;
use App\Models\Meet;
use App\Models\Subject;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function showAttendanceForm(Request $request)
    {
        $allSubjects = Subject::all();
        $classes = Classes::all();
        $students = null;
        $subjectName = '';
        $subjectId = '';
        $className = '';
        $date = '';
        $topic = '';

        if ($request->has('subject_id') && $request->has('class')) {
            $subjectId = $request->input('subject_id');
            $className = $request->input('class');
            $date = $request->input('date');
            $topic = $request->input('topic');

            $class = Classes::where('subject_id', $subjectId)
                            ->where('className', $className)
                            ->first();

            if ($class) {
                $students = $class->students()->get();
                $subjectName = Subject::find($subjectId)->subjectName;
            }
        }

        return view('attendance', compact('allSubjects', 'classes', 'students', 'subjectName', 'subjectId', 'className', 'date', 'topic'));
    }

    public function submitAttendance(Request $request)
    {
        $subjectId = $request->input('subject_id');
        $className = $request->input('class');
        $date = $request->input('date');
        $topic = $request->input('topic');
        $statuses = $request->input('status');

        $class = Classes::where('subject_id', $subjectId)
                        ->where('className', $className)
                        ->first();

        if (!$class) {
            return redirect()->back()->with('error', 'Class not found.');
        }

        $meet = Meet::create([
            'date' => $date,
            'topic' => $topic,
            'classes_id' => $class->id,
        ]);

        foreach ($statuses as $studentId => $status) {
            $join = $class->joins()->where('student_id', $studentId)->first();

            if ($join) {
                Attendance::create([
                    'statusAbsen' => $status,
                    'join_id' => $join->id,
                    'meet_id' => $meet->id,
                ]);
            }
        }

        return redirect()->route('attendanceForm')->with('success', 'Attendance recorded successfully.');
    }
}