<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\BasicInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdminPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Hod\HodController;
use App\Http\Controllers\Lecturer\LecturerController;
use App\Http\Controllers\Lecturer\CourseUnitController;
use App\Http\Controllers\Lecturer\CourseworkController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Student\ProjectController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AnalyticsController;

// ── Authentication ──
Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Admin ──
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/basicinfo', [BasicInfoController::class, 'index'])->name('basicinfo');
    Route::get('/basic-info/{id}', [BasicInfoController::class, 'show'])->name('basicinfo.show');

    Route::get('/students', [StudentController::class, 'index'])->name('students');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
    Route::delete('/students/deleteAll', [StudentController::class, 'deleteAll'])->name('students.deleteAll');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');

    Route::get('/api/departments/{department}/courses', [StudentController::class, 'getCourses'])->name('api.department.courses');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/data', [AnalyticsController::class, 'getData'])->name('analytics.data');
    Route::get('/analytics/courses/{department}', [AnalyticsController::class, 'getCourses'])->name('analytics.courses');
    Route::get('/analytics/students/{course}', [AnalyticsController::class, 'getStudents'])->name('analytics.students');
    Route::get('/analytics/search', [AnalyticsController::class, 'searchStudents'])->name('analytics.search');

    Route::get('/results', [ResultsController::class, 'index'])->name('results');

    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::post('/report/generate', [ReportController::class, 'generate'])->name('report.generate');
    Route::post('/reports/download-all', [ReportController::class, 'generateAllReports'])->name('report.generateAll');

    Route::get('/export', [ExportController::class, 'index'])->name('export');
    Route::get('/export/download', [ExportController::class, 'download'])->name('export.download');

    Route::get('/password/reset', [AdminPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [AdminPasswordController::class, 'reset'])->name('password.update');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::get('/contacts', [ContactsController::class, 'index'])->name('contacts');

    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('index');
        Route::post('/', [StaffController::class, 'store'])->name('store');
        Route::put('/{user}', [StaffController::class, 'update'])->name('update');
        Route::delete('/{user}', [StaffController::class, 'destroy'])->name('destroy');
    });
});

// ── Head of Department ──
Route::middleware(['auth', 'role:hod'])->prefix('hod')->name('hod.')->group(function () {
    Route::get('/dashboard', [HodController::class, 'dashboard'])->name('dashboard');
    Route::get('/lecturers', [HodController::class, 'lecturers'])->name('lecturers');
    Route::get('/students', [HodController::class, 'students'])->name('students');
    Route::get('/students/{student}/performance', [HodController::class, 'studentPerformance'])->name('students.performance');
    Route::get('/password/reset', [HodController::class, 'showResetForm'])->name('password');
    Route::post('/password/reset', [HodController::class, 'resetPassword'])->name('password.update');
});

// ── Lecturer ──
Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [LecturerController::class, 'students'])->name('students');

    // Course Units
    Route::get('/course-units', [CourseUnitController::class, 'index'])->name('course-units');
    Route::post('/course-units', [CourseUnitController::class, 'store'])->name('course-units.store');
    Route::put('/course-units/{courseUnit}', [CourseUnitController::class, 'update'])->name('course-units.update');
    Route::delete('/course-units/{courseUnit}', [CourseUnitController::class, 'destroy'])->name('course-units.destroy');

    // Coursework
    Route::get('/coursework', [CourseworkController::class, 'index'])->name('coursework');
    Route::post('/coursework', [CourseworkController::class, 'store'])->name('coursework.store');
    Route::put('/coursework/{coursework}', [CourseworkController::class, 'update'])->name('coursework.update');
    Route::delete('/coursework/{coursework}', [CourseworkController::class, 'destroy'])->name('coursework.destroy');
    Route::get('/coursework/{coursework}/submissions', [CourseworkController::class, 'submissions'])->name('coursework.submissions');
    Route::post('/marks/{submission}', [CourseworkController::class, 'awardMark'])->name('marks.award');
});

// ── Student Portal ──
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/performance', [StudentPortalController::class, 'performance'])->name('performance');
    Route::get('/coursework', [StudentPortalController::class, 'coursework'])->name('coursework');
    Route::post('/submit/{coursework}', [StudentPortalController::class, 'submit'])->name('submit');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
});
