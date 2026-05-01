<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class HomeController extends Controller
{
    /**
     * Display the attendance page with subjects data.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch all subjects from the database
        $subjects = Subject::all();

        // Pass the subjects to the view
        return view('subject', [
            'subjects' => $subjects
        ]);
    }
}
