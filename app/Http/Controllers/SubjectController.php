<?php
// app/Http/Controllers/SubjectController.php
namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    
    public function index()
    {
        $subjects = Subject::all();
        return view('subject', compact('subjects'));
    }
public function store(Request $request)
{
    // Validate input
    $request->validate([
        'subjectName' => 'required|string|max:255',
        'semester' => 'required|integer',
        'class' => 'required|string|max:1',
        'firstDay' => 'required|string',
        'firstStartTime' => 'required|date_format:H:i',
        'firstEndTime' => 'required|date_format:H:i|after:firstStartTime',
        'secondDay' => 'required|string',
        'secondStartTime' => 'required|date_format:H:i',
        'secondEndTime' => 'required|date_format:H:i|after:secondStartTime',
    ]);

    // Create new subject
    $subject = Subject::create([
        'subjectName' => $request->subjectName,
        'semester' => $request->semester,
    ]);

    // Create new class for the subject
    $class = Classes::create([
        'className' => $request->class,
        'year' => now()->year,
        'subject_id' => $subject->id,
    ]);

    // Create new schedules for the class
    $firstSchedule = Schedule::create([
        'day' => $request->firstDay,
        'startTime' => $request->firstStartTime,
        'endTime' => $request->firstEndTime,
    ]);

    $secondSchedule = Schedule::create([
        'day' => $request->secondDay,
        'startTime' => $request->secondStartTime,
        'endTime' => $request->secondEndTime,
    ]);

    // Attach schedules to the class
    $class->schedules()->attach([$firstSchedule->id, $secondSchedule->id]);

    // Redirect back to the subject form with a success message
    return redirect()->route('subject.index')->with('success', 'Subject, class, and schedules added successfully!');
}
public function destroy($id)
{
    $subject = Subject::findOrFail($id);

    // Delete all classes and their schedules associated with the subject
    foreach ($subject->classes as $class) {
        $class->schedules()->delete();
        $class->delete();
    }

    // Delete the subject
    $subject->delete();

    // Redirect to the index route with a success message
    return redirect()->back()->with('success', 'Subject, classes, and schedules deleted successfully!');
}

public function update(Request $request, $id)
{
    // Validate input
    $request->validate([
        'subjectName' => 'required|string|max:255',
        'semester' => 'required|integer',
        'class' => 'required|string|max:1',
        'firstDay' => 'required|string',
        'firstStartTime' => 'required|date_format:H:i',
        'firstEndTime' => 'required|date_format:H:i|after:firstStartTime',
        'secondDay' => 'required|string',
        'secondStartTime' => 'required|date_format:H:i',
        'secondEndTime' => 'required|date_format:H:i|after:secondStartTime',
    ]);

    // Update subject
    $subject = Subject::findOrFail($id);
    $subject->update([
        'subjectName' => $request->subjectName,
        'semester' => $request->semester,
    ]);

    // Update class
    $class = $subject->classes()->first();
    $class->update([
        'className' => $request->class,
    ]);

    // Update schedules
    $schedules = $class->schedules;
    $schedules[0]->update([
        'day' => $request->firstDay,
        'startTime' => $request->firstStartTime,
        'endTime' => $request->firstEndTime,
    ]);

    $schedules[1]->update([
        'day' => $request->secondDay,
        'startTime' => $request->secondStartTime,
        'endTime' => $request->secondEndTime,
    ]);

    // Redirect back to the subject form with a success message
    return redirect()->route('subject.index')->with('success', 'Subject, class, and schedules updated successfully!');
}

public function show($id)
{
    $subject = Subject::with('classes')->findOrFail($id);
    $class = $subject->classes->first(); // Assuming you want to show the first class
    return view('subject.details', compact('subject', 'class'));
}

// public function destroy($id)
// {
//     $subject = Subject::findOrFail($id);
//     $subject->delete();

//     return redirect()->route('subject')->with('success', 'Subject deleted successfully!');
// }
}