<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

Route::get('/', function () {
    $user = request()->user();
    if ($user) {
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = request()->user();
    $adminRoleExists = Role::query()
        ->where('name', 'admin')
        ->where('guard_name', 'web')
        ->exists();

    return view('dashboard', [
        'studentCount' => Student::count(),
        'courseCount' => Course::count(),
        'adminCount' => $adminRoleExists
            ? User::query()->whereHas('roles', fn ($query) => $query->where('name', 'admin')->where('guard_name', 'web'))->count()
            : 0,
        'isAdmin' => $adminRoleExists ? ($user?->hasRole('admin') ?? false) : false,
    ]);
})->middleware(['auth', 'role:student'])->name('dashboard');

Route::get('/admin/dashboard', function () {
    $adminRoleExists = Role::query()
        ->where('name', 'admin')
        ->where('guard_name', 'web')
        ->exists();

    return view('admin.dashboard', [
        'studentCount' => Student::count(),
        'courseCount' => Course::count(),
        'adminCount' => $adminRoleExists
            ? User::query()->whereHas('roles', fn ($query) => $query->where('name', 'admin')->where('guard_name', 'web'))->count()
            : 0,
        'recentStudents' => Student::with('courses')->latest()->take(5)->get(),
        'recentCourses' => Course::latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('students', StudentController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
});



Route::middleware(['auth', 'role:student'])->group(function () {
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
});

require __DIR__.'/auth.php';
