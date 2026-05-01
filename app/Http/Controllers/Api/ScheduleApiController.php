<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;

class ScheduleApiController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('classes.schedules')->get();
        return response()->json($subjects);
    }
}
