<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Fetch students with their associated classes and subjects
        $students = Student::with(['classes.subject', 'subjects'])->get();

        // Pass the students to the view
        return view('student', compact('students'));
    }

    public function getStudents()
    {
        $students = Student::with('subjects', 'classes')->get();
        return response()->json($students);
    }

    public function show($id)
    {
        // Fetch student by ID, including related subjects and classes
        $student = Student::with(['subjects', 'classes'])->findOrFail($id);

        // Redirect to 'studentlist.detail' view
        return view('studentlist.detail', compact('student'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'studentName' => 'required|string|max:255',
        ]);

        Student::create([
            'studentName' => $request->studentName,
        ]);

        return redirect()->back()->with('success', 'Student added successfully!');
    }

    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'studentName' => 'required|string|max:255',
        ]);

        // Fetch student by ID
        $student = Student::findOrFail($id);

        // Update student name
        $student->update([
            'studentName' => $request->studentName,
        ]);

        // Redirect back to the student list with a success message
        return redirect()->route('student.index')->with('success', 'Student name updated successfully!');
    }
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->back()->with('success', 'Student removed successfully!');
    }

   

    public function showAssignPage($id)
    {
        $student = Student::findOrFail($id);
        $allSubjects = Subject::all();
        $classes = Classes::all();

        return view('studentlist.assign', compact('student', 'allSubjects', 'classes'));
    }


    public function assign(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class' => 'required|string|max:1',
        ]);
    
        // Find the student by ID
        $student = Student::findOrFail($id);
    
        // Find the class by subject_id and class name
        $class = Classes::where('subject_id', $request->subject_id)
                        ->where('className', $request->class)
                        ->first();
    
        // If the class does not exist, create it
        if (!$class) {
            $class = Classes::create([
                'className' => $request->class,
                'year' => now()->year,
                'subject_id' => $request->subject_id,
            ]);
        }
    
        // Attach the student to the class with a default score and subject_id
        $student->classes()->attach($class->id, [
            'score' => 0,
            'subject_id' => $request->subject_id
        ]);
    
        // Redirect back with a success message
        return redirect()->route('student.detail', $student->id)->with('success', 'Student assigned successfully!');
    }

    
    
}
    
