<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Meet;

class MeetApiController extends Controller
{
    public function show($id)
    {
        $meet = Meet::with(['classes.subject', 'classes.students.joins.attendances', 'attendances'])
            ->findOrFail($id);

        return response()->json([
            'meet' => $meet,
            'students' => $meet->classes ? $meet->classes->students : [],
            'attendances' => $meet->attendances,
        ]);
    }
}
