<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\QuestionnaireController;


Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth');

Route::get('/admin/users', [UserController::class, 'index'])->middleware('auth');
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->middleware('auth');

Route::get('/admin/users/create', [UserController::class, 'create'])->middleware('auth');
Route::post('/admin/users', [UserController::class, 'store'])->middleware('auth');

Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->middleware('auth');
Route::put('/admin/users/{id}', [UserController::class, 'update'])->middleware('auth');


Route::get('/admin/assessments', [AssessmentController::class, 'index'])->middleware('auth');
Route::post('/admin/assessments/{id}/approve', [AssessmentController::class, 'approve'])->middleware('auth');
Route::post('/admin/assessments/{id}/reject', [AssessmentController::class, 'reject'])->middleware('auth');


Route::get('/admin/questionnaires', [QuestionnaireController::class, 'index']);
Route::get('/admin/questionnaires/create', [QuestionnaireController::class, 'create']);
Route::post('/admin/questionnaires', [QuestionnaireController::class, 'store']);

Route::get('/admin/questionnaires/{id}/edit', [QuestionnaireController::class, 'edit']);
Route::put('/admin/questionnaires/{id}', [QuestionnaireController::class, 'update']);

Route::delete('/admin/questionnaires/{id}', [QuestionnaireController::class, 'destroy']);

Route::get('/admin/questionnaires/assign', [QuestionnaireController::class, 'assignForm']);
Route::post('/admin/questionnaires/assign', [QuestionnaireController::class, 'assignStore']);
