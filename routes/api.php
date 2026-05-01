<?php

use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\MeetApiController;
use App\Http\Controllers\Api\ScheduleApiController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\SubjectApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/dashboard', [DashboardApiController::class, 'index']);

Route::get('/subjects', [SubjectApiController::class, 'index']);
Route::get('/subjects/{id}', [SubjectApiController::class, 'show']);
Route::post('/subjects', [SubjectApiController::class, 'store']);
Route::put('/subjects/{id}', [SubjectApiController::class, 'update']);
Route::delete('/subjects/{id}', [SubjectApiController::class, 'destroy']);
Route::get('/subjects/{id}/meets', [SubjectApiController::class, 'showMeets']);

Route::get('/students', [StudentApiController::class, 'index']);
Route::get('/students/{id}', [StudentApiController::class, 'show']);
Route::post('/students', [StudentApiController::class, 'store']);
Route::put('/students/{id}', [StudentApiController::class, 'update']);
Route::delete('/students/{id}', [StudentApiController::class, 'destroy']);
Route::get('/students/{id}/assign-options', [StudentApiController::class, 'assignOptions']);
Route::post('/students/{id}/assign', [StudentApiController::class, 'assign']);

Route::get('/schedule', [ScheduleApiController::class, 'index']);

Route::get('/attendance/options', [AttendanceApiController::class, 'formOptions']);
Route::get('/attendance/students', [AttendanceApiController::class, 'getStudentsForClass']);
Route::post('/attendance', [AttendanceApiController::class, 'submit']);

Route::get('/meets/{id}', [MeetApiController::class, 'show']);
