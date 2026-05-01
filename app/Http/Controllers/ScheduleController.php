<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class ScheduleController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('classes.schedules')->get();
        return view('schedule', compact('subjects'));
    }
}