<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CriteriaController;
use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\QuestionnaireController;
use App\Http\Controllers\Api\GuruDashboardController;



Route::post('/login', [AuthController::class, 'login']);
Route::get('/criteria', [CriteriaController::class, 'index']);
    // Route::get('/assessments', [AssessmentController::class, 'index']);

Route::middleware('auth:sanctum', 'role:guru,karyawan')->group(function () {
    Route::post('/assessments', [AssessmentController::class, 'store']);
    // Route::post('/assessments', [AssessmentController::class, 'store']);
});
Route::middleware('auth:sanctum', 'role:kepsek,admin')->group(function () {
    Route::get('/assessments', [AssessmentController::class, 'index']);
    Route::post('/assessments/{id}/approve', [AssessmentController::class, 'approve']);
    Route::post('/assessments/{id}/reject', [AssessmentController::class, 'reject']);
    Route::get('/dashboard', [AssessmentController::class, 'dashboard']);

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->get('/my-questionnaires', [QuestionnaireController::class, 'my']);
Route::get('/my-dashboard', [AssessmentController::class, 'myDashboard'])
    ->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/my-questionnaire-status', [GuruDashboardController::class, 'myQuestionnaireStatus']);
});