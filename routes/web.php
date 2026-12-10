<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\StaffController;
use App\Http\Middleware\EnsureRole;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

/* ---------------- PUBLIK ---------------- */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])->name('registration.store');

Route::get('/courses/{course}/availability', function (Course $course) {
    $registered = $course->enrollments()->count();

    return response()->json([
        'id'         => $course->id,
        'code'       => $course->code,
        'course'     => $course->name,
        'status'     => $course->status,
        'quota'      => $course->quota,
        'registered' => $registered,
        'remaining'  => max(0, $course->quota - $registered),
    ]);
})->name('courses.availability');

/* ---------------- AUTENTIKASI ---------------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

/* ---------------- STAFF (Admin + Operator) ---------------- */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('courses', CourseController::class)->except(['destroy']);
    Route::resource('participants', ParticipantController::class)->except(['destroy']);
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

    /* ---------------- KHUSUS ADMIN ---------------- */
    Route::middleware(EnsureRole::class . ':admin')->group(function () {
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

        Route::resource('staff', StaffController::class)
            ->parameters(['staff' => 'user'])
            ->except(['show']);

        // UAS 16: Audit Log
        Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
