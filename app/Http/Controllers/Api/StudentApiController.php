<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function index()
    {
        $students = Student::with(['classes.subject', 'subjects'])->get();
        return response()->json($students);
    }

    public function show($id)
    {
        $student = Student::with(['subjects', 'classes.subject'])->findOrFail($id);
        return response()->json($student);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studentName' => 'required|string|max:255',
        ]);

        $student = Student::create([
            'studentName' => $validated['studentName'],
        ]);

        return response()->json($student, 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'studentName' => 'required|string|max:255',
        ]);

        $student = Student::findOrFail($id);
        $student->update(['studentName' => $validated['studentName']]);

        return response()->json($student);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json(['message' => 'Student deleted']);
    }

    public function assign(Request $request, $id)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class' => 'required|string|max:1',
        ]);

        $student = Student::findOrFail($id);

        $class = Classes::where('subject_id', $validated['subject_id'])
            ->where('className', $validated['class'])
            ->first();

        if (!$class) {
            $class = Classes::create([
                'className' => $validated['class'],
                'year' => now()->year,
                'subject_id' => $validated['subject_id'],
            ]);
        }

        $student->classes()->attach($class->id, [
            'score' => 0,
            'subject_id' => $validated['subject_id'],
        ]);

        return response()->json($student->load(['classes.subject', 'subjects']));
    }

    public function assignOptions($id)
    {
        $student = Student::findOrFail($id);
        $allSubjects = Subject::all();
        $classes = Classes::all();

        return response()->json([
            'student' => $student,
            'allSubjects' => $allSubjects,
            'classes' => $classes,
        ]);
    }
}
