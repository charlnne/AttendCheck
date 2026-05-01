<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Dosen;

class DetailController extends Controller
{
    public function show($id)
    {
        // Ambil data subject berdasarkan ID
        $subject = Subject::findOrFail($id);
        
        // Ambil data dosen dan kelas terkait dengan mata kuliah
        $dosen = $subject->dosen;  // Misalkan relasi sudah ada di model Subject
        $classes = $subject->classes;    // Ambil semua kelas terkait

        // Kirim data ke view
        return view('subject.details', compact('subject', 'dosen', 'classes'));
    }
}


