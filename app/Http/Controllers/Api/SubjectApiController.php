<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectApiController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('classes.schedules')->get();
        return response()->json($subjects);
    }

    public function show($id)
    {
        $subject = Subject::with('classes.schedules')->findOrFail($id);
        return response()->json($subject);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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

        $subject = Subject::create([
            'subjectName' => $validated['subjectName'],
            'semester' => $validated['semester'],
        ]);

        $class = Classes::create([
            'className' => $validated['class'],
            'year' => now()->year,
            'subject_id' => $subject->id,
        ]);

        $firstSchedule = Schedule::create([
            'day' => $validated['firstDay'],
            'startTime' => $validated['firstStartTime'],
            'endTime' => $validated['firstEndTime'],
        ]);

        $secondSchedule = Schedule::create([
            'day' => $validated['secondDay'],
            'startTime' => $validated['secondStartTime'],
            'endTime' => $validated['secondEndTime'],
        ]);

        $class->schedules()->attach([$firstSchedule->id, $secondSchedule->id]);

        return response()->json($subject->load('classes.schedules'), 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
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

        $subject = Subject::findOrFail($id);
        $subject->update([
            'subjectName' => $validated['subjectName'],
            'semester' => $validated['semester'],
        ]);

        $class = $subject->classes()->first();
        if ($class) {
            $class->update(['className' => $validated['class']]);

            $schedules = $class->schedules;
            if (isset($schedules[0])) {
                $schedules[0]->update([
                    'day' => $validated['firstDay'],
                    'startTime' => $validated['firstStartTime'],
                    'endTime' => $validated['firstEndTime'],
                ]);
            }
            if (isset($schedules[1])) {
                $schedules[1]->update([
                    'day' => $validated['secondDay'],
                    'startTime' => $validated['secondStartTime'],
                    'endTime' => $validated['secondEndTime'],
                ]);
            }
        }

        return response()->json($subject->load('classes.schedules'));
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);

        foreach ($subject->classes as $class) {
            $class->schedules()->delete();
            $class->delete();
        }

        $subject->delete();

        return response()->json(['message' => 'Subject deleted']);
    }

    public function showMeets($id)
    {
        $subject = Subject::with('classes.meets')->findOrFail($id);
        $meets = collect();
        foreach ($subject->classes as $class) {
            $meets = $meets->merge($class->meets);
        }
        return response()->json($meets);
    }
}
