<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\QuestionnaireController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TrackingController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'kepsek'  => redirect()->route('admin.dashboard'),
        'yayasan' => redirect()->route('admin.dashboard'),
        'guru'    => redirect('/dashboard'), // optional
        default   => redirect()->route('login'),
    };
});

/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        // 🔐 Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // 🏠 Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | USERS (ADMIN ONLY)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });

        /*
        |--------------------------------------------------------------------------
        | ASSESSMENT (KEPSEK)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:kepsek,admin')->group(function () {

            Route::get('/assessments', [AssessmentController::class, 'index'])
                ->name('assessments.index');

            Route::post('/assessments/{id}/approve', [AssessmentController::class, 'approve'])
                ->name('assessments.approve');

            Route::post('/assessments/{id}/reject', [AssessmentController::class, 'reject'])
                ->name('assessments.reject');
        });

        /*
        |--------------------------------------------------------------------------
        | QUESTIONNAIRE (ADMIN ONLY)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:admin')->group(function () {

            Route::get('/questionnaires', [QuestionnaireController::class, 'index'])
                ->name('questionnaires.index');

            Route::post('/questionnaires', [QuestionnaireController::class, 'store'])
                ->name('questionnaires.store');

            Route::post('/questionnaires/{id}/update', [QuestionnaireController::class, 'update'])
                ->name('questionnaires.update');

            Route::delete('/questionnaires/{id}', [QuestionnaireController::class, 'destroy'])
                ->name('questionnaires.destroy');

            Route::post('/questionnaires/{id}/toggle', [QuestionnaireController::class, 'toggle'])
                ->name('questionnaires.toggle');

            // Assign
            Route::get('/questionnaires/assign', [QuestionnaireController::class, 'assignForm'])
                ->name('questionnaires.assign');

            Route::post('/questionnaires/assign', [QuestionnaireController::class, 'assignStore'])
                ->name('questionnaires.assign.store');
        });

        /*
        |--------------------------------------------------------------------------
        | TRACKING (KEPSEK + YAYASAN)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:kepsek,yayasan,admin')->group(function () {

            Route::get('/tracking', [TrackingController::class, 'index'])
                ->name('tracking.index');
        });

        /*
        |--------------------------------------------------------------------------
        | REPORT (YAYASAN + ADMIN)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:yayasan,admin')->group(function () {

            Route::get('/report', [ReportController::class, 'index'])
                ->name('report.index');

            Route::get('/report/{id}', [ReportController::class, 'show'])
                ->name('report.show');
        });
    });