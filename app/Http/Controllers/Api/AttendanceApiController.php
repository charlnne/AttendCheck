<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classes;
use App\Models\Meet;
use App\Models\Subject;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    public function formOptions()
    {
        $allSubjects = Subject::all();
        $classes = Classes::all();

        return response()->json([
            'allSubjects' => $allSubjects,
            'classes' => $classes,
        ]);
    }

    public function getStudentsForClass(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|integer',
            'class' => 'required|string|max:1',
        ]);

        $class = Classes::where('subject_id', $request->subject_id)
            ->where('className', $request->class)
            ->first();

        if (!$class) {
            return response()->json(['students' => []]);
        }

        $students = $class->students()->get();
        $subject = Subject::find($request->subject_id);

        return response()->json([
            'students' => $students,
            'subjectName' => $subject ? $subject->subjectName : '',
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|integer',
            'class' => 'required|string|max:1',
            'date' => 'required|date',
            'topic' => 'required|string',
            'status' => 'required|array',
        ]);

        $class = Classes::where('subject_id', $validated['subject_id'])
            ->where('className', $validated['class'])
            ->first();

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $meet = Meet::create([
            'date' => $validated['date'],
            'topic' => $validated['topic'],
            'classes_id' => $class->id,
        ]);

        foreach ($validated['status'] as $studentId => $status) {
            $join = $class->joins()->where('student_id', $studentId)->first();
            if ($join) {
                Attendance::create([
                    'statusAbsen' => $status,
                    'join_id' => $join->id,
                    'meet_id' => $meet->id,
                ]);
            }
        }

        return response()->json([
            'message' => 'Attendance recorded',
            'meet' => $meet,
        ], 201);
    }
}
