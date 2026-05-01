<?php

use App\Http\Controllers\DetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\MeetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('/login');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '123') {
        return redirect('/dashboard');
    } else {
        return redirect('/login')->with('error', 'Invalid credentials');
    }
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

Route::get('/subject', function () {
    return view('subject');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/subject', [HomeController::class, 'index'])->name('subject');
// Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');
Route::get('/subject/{id}', [SubjectController::class, 'show'])->name('subject.details');
// Route::get('/subject/add', [SubjectController::class, 'create'])->name('subject.add');
Route::post('/subject/store', [SubjectController::class, 'store'])->name('subject.store');
Route::get('/subjects', [SubjectController::class, 'index'])->name('subject.index');
Route::get('/subjects/{id}', [SubjectController::class, 'show'])->name('subjects.show');
Route::get('/subjects/{id}/meets', [SubjectController::class, 'showMeets'])->name('subjects.meets');

Route::get('/meets/{id}', [MeetController::class, 'show'])->name('meets.show');
Route::post('/meetings/{id}/attendance', [MeetController::class, 'updateAttendance'])->name('meetings.updateAttendance');

Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');

Route::get('/studentlist', [StudentController::class, 'index'])->name('student.index');
Route::get('/studentlist/{id}', [StudentController::class, 'show'])->name('student.detail');
Route::get('/studentlist/{id}/assign', [StudentController::class, 'assign'])->name('student.assign');
Route::delete('/studentlist/{id}/remove', [StudentController::class, 'destroy'])->name('student.remove');
Route::post('/students', [StudentController::class, 'store'])->name('student.store');
Route::get('/students', [StudentController::class, 'getStudents']);
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('student.update');
Route::get('/studentlist', [StudentController::class, 'index'])->name('student');
Route::get('/studentlist/{id}/assign', [StudentController::class, 'showAssignPage'])->name('student.assign.page');
Route::post('/studentlist/{id}/assign', [StudentController::class, 'assign'])->name('student.assign');

Route::post('/subjects', [SubjectController::class, 'store'])->name('subject.store');
Route::get('/subjects/{id}', [SubjectController::class, 'show'])->name('subjects.show');
Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');

Route::post('/subject/store', [SubjectController::class, 'store'])->name('subject.store');
Route::get('/subjects', [SubjectController::class, 'index'])->name('subject.index');
Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');
Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');
Route::put('/subject/{id}', [SubjectController::class, 'update'])->name('subject.update');
Route::post('/studentlist/{id}/assign', [StudentController::class, 'assign'])->name('student.assign');
Route::post('/generateSheet', [AttendanceController::class, 'generateSheet'])->name('generateSheet');

Route::get('/attendance', [AttendanceController::class, 'showAttendanceForm'])->name('attendanceForm');
Route::post('/generateSheet', [AttendanceController::class, 'generateSheet'])->name('generateSheet');
Route::get('/students', [AttendanceController::class, 'getStudents']);
Route::post('/submitAttendance', [AttendanceController::class, 'submitAttendance'])->name('submitAttendance');
Route::get('/subject/{id}', [SubjectController::class, 'show'])->name('subject.details');
Route::get('/meets/{id}', [MeetController::class, 'show'])->name('meets.show');
Route::post('/submitAttendance', [AttendanceController::class, 'submitAttendance'])->name('submitAttendance');

Route::get('/attendance', [AttendanceController::class, 'showAttendanceForm'])->name('attendanceForm');
Route::get('/students', [AttendanceController::class, 'getStudents']);
Route::post('/submitAttendance', [AttendanceController::class, 'submitAttendance'])->name('submitAttendance');
// Route::post('/attendance/submit', [AttendanceController::class, 'submitAttendance'])->name('submitAttendance');

Route::post('/generateSheet', [AttendanceController::class, 'generateSheet'])->name('generateSheet');
Route::get('/dashboard', action: [DashboardController::class, 'index'])->name('dashboard');