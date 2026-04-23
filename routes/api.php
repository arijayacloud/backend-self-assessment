<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CriteriaController;
use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\QuestionnaireController;
use App\Http\Controllers\Api\GuruDashboardController;
use App\Http\Controllers\Api\AssignmentController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);
Route::get('/criteria', [CriteriaController::class, 'index']);

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/my-dashboard', [AssessmentController::class, 'myDashboard']);
    Route::get('/my-questionnaire-status', [GuruDashboardController::class, 'myQuestionnaireStatus']);

    /*
    |--------------------------------------------------------------------------
    | QUESTIONNAIRE
    |--------------------------------------------------------------------------
    */
    Route::get('/my-questionnaires', [QuestionnaireController::class, 'my']);

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENT (🔥 BARU)
    |--------------------------------------------------------------------------
    */
    Route::get('/assignments', [AssignmentController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | ASSESSMENT (ROLE: GURU / KARYAWAN)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:guru,karyawan')->group(function () {

        Route::post('/assessments', [AssessmentController::class, 'store']);

    });

});