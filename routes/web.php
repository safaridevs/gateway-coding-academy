<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\Admin\EnrollmentAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [EnrollmentController::class, 'index'])->name('home');

// Route::view('/programs/python-for-beginners', 'programs.python-for-beginners')->name('program.python');
// Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');
Route::view('/programs/python-for-beginners', 'programs.python-for-beginners')->name('programs.python-for-beginners');
Route::view('/programs/web-development-basics', 'programs.web-development-basics')->name('programs.web-development-basics');
Route::view('/programs/robotics-and-sensors', 'programs.robotics-and-sensors')->name('programs.robotics-and-sensors');
Route::view('/programs/game-development', 'programs.game-development')->name('programs.game-development');
Route::view('/programs/cloud-and-ai-for-kids', 'programs.cloud-and-ai-for-kids')->name('programs.cloud-and-ai-for-kids');
Route::view('/programs/coding-camps-and-clubs', 'programs.coding-camps-and-clubs')->name('programs.coding-camps-and-clubs');

Route::middleware('auth')->group(function () {
    Route::get('/programs/{slug}/enroll', [EnrollmentController::class, 'create'])->name('enroll.create');
    Route::post('/programs/{slug}/enroll', [EnrollmentController::class, 'store'])->name('enroll.store');
    Route::get('/programs/{slug}/enroll/success', [EnrollmentController::class, 'success'])->name('enroll.success');

    // Parent dashboard
    Route::get('/my-enrollments', [EnrollmentController::class, 'myEnrollments'])->name('enroll.my');
    
    // Payment routes
    Route::get('/enrollments/{enrollment}/payment', [EnrollmentController::class, 'payment'])->name('enroll.payment');
    Route::post('/enrollments/{enrollment}/payment', [EnrollmentController::class, 'processPayment'])->name('enroll.processPayment');
    
    // Instructor application
    Route::get('/apply-instructor', [\App\Http\Controllers\InstructorApplicationController::class, 'create'])->name('instructor.apply');
    Route::post('/apply-instructor', [\App\Http\Controllers\InstructorApplicationController::class, 'store'])->name('instructor.apply.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [EnrollmentAdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/enrollments', [EnrollmentAdminController::class, 'index'])->name('admin.enrollments.index');
    Route::post('/enrollments/{enrollment}/status', [EnrollmentAdminController::class, 'updateStatus'])->name('admin.enrollments.updateStatus');
    
    Route::get('/programs', [\App\Http\Controllers\Admin\ProgramAdminController::class, 'index'])->name('admin.programs.index');
    Route::get('/programs/create', [\App\Http\Controllers\Admin\ProgramAdminController::class, 'create'])->name('admin.programs.create');
    Route::post('/programs', [\App\Http\Controllers\Admin\ProgramAdminController::class, 'store'])->name('admin.programs.store');
    Route::get('/programs/{program}/edit', [\App\Http\Controllers\Admin\ProgramAdminController::class, 'edit'])->name('admin.programs.edit');
    Route::put('/programs/{program}', [\App\Http\Controllers\Admin\ProgramAdminController::class, 'update'])->name('admin.programs.update');
    
    Route::get('/instructors', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'index'])->name('admin.instructors.index');
    Route::get('/instructors/create', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'create'])->name('admin.instructors.create');
    Route::post('/instructors', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'store'])->name('admin.instructors.store');
    Route::get('/instructors/{instructor}/edit', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'edit'])->name('admin.instructors.edit');
    Route::put('/instructors/{instructor}', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'update'])->name('admin.instructors.update');
    
    Route::get('/applications', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'applications'])->name('admin.applications.index');
    Route::post('/applications/{application}/interview', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'scheduleInterview'])->name('admin.applications.interview');
    Route::post('/applications/{application}/approve', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'approveApplication'])->name('admin.applications.approve');
    Route::post('/applications/{application}/reject', [\App\Http\Controllers\Admin\InstructorAdminController::class, 'rejectApplication'])->name('admin.applications.reject');
});

Route::middleware(['auth', 'instructor'])->prefix('instructor')->group(function () {
    Route::get('/', [\App\Http\Controllers\InstructorController::class, 'dashboard'])->name('instructor.dashboard');
    Route::get('/messages', [\App\Http\Controllers\InstructorController::class, 'messages'])->name('instructor.messages');
    Route::post('/messages', [\App\Http\Controllers\InstructorController::class, 'sendMessage'])->name('instructor.sendMessage');
});

// Route::get('/programs/{slug}/enroll', [EnrollmentController::class, 'create'])
// ->name('enroll.create');
// Route::post('/programs/{slug}/enroll', [EnrollmentController::class, 'store'])
//  ->middleware('throttle:5,60') // ✅ 5 per hour per IP
//  ->name('enroll.store');
// Route::get('/programs/{slug}/enroll/success', [EnrollmentController::class, 'success'])->name('enroll.success');

Route::get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    if (auth()->user()->instructor) {
        return redirect()->route('instructor.dashboard');
    }
    return app(EnrollmentController::class)->dashboard();
})->middleware(['auth', 'verified'])->name('dashboard');
// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::resource('programs', ProgramController::class);
// });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
