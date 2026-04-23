<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\QuestionnaireController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TrackingController;


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

/*
    |--------------------------------------------------------------------------
    | Guest Routes (Belum login)
    |--------------------------------------------------------------------------
    */

Route::get('/', function () {
    return redirect('admin/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
});

Route::prefix('admin')->name('admin.')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])->name('login.post');


    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth')->group(function () {

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Users (CRUD)
        |--------------------------------------------------------------------------
        */
        Route::resource('users', UserController::class)->except(['show']);

        /*
        |--------------------------------------------------------------------------
        | Assessments
        |--------------------------------------------------------------------------
        */
        Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
        Route::post('/assessments/{id}/approve', [AssessmentController::class, 'approve'])->name('assessments.approve');
        Route::post('/assessments/{id}/reject', [AssessmentController::class, 'reject'])->name('assessments.reject');


        /*
        |--------------------------------------------------------------------------
        | Questionnaires (CRUD + Assign)
        |--------------------------------------------------------------------------
        */
        Route::get('/questionnaires', [QuestionnaireController::class, 'index']);
        Route::post('/questionnaires', [QuestionnaireController::class, 'store']);
        Route::post('/questionnaires/{id}/update', [QuestionnaireController::class, 'update']);
        Route::delete('/questionnaires/{id}', [QuestionnaireController::class, 'destroy']);
        Route::post('/questionnaires/{id}/toggle', [QuestionnaireController::class, 'toggle']);

        // Assign questionnaire
        Route::get('/questionnaires/assign', [QuestionnaireController::class, 'assignForm'])->name('questionnaires.assign');
        Route::post('/questionnaires/assign', [QuestionnaireController::class, 'assignStore'])->name('questionnaires.assign.assignStore');

        //Report

        Route::get('/report', [ReportController::class, 'index'])->name('report.index');
        Route::get('/report/{id}', [ReportController::class, 'show'])->name('report.show');

        // Tracking
        Route::get('/tracking', [TrackingController::class, 'index']);
    });
});
