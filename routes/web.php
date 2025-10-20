<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MailController;
// use App\Http\Controllers\OldStudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPaymentController;
use App\Http\Controllers\PublicStudentRegistrationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\StrandController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckUserRole;
use App\Models\Barangay;
use App\Models\City;
use App\Models\School;
use App\Models\Strand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $strands = Strand::orderBy('cluster')->orderBy('Strand_Name')->get()->groupBy('cluster');

    return view('welcome', ['strands' => $strands]);
})->name('welcome');

// Student Routes
Route::prefix('student')->middleware([CheckUserRole::class.':students'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'studentDashboard'])
        ->name('student.dashboard');
    Route::get('/subjects', [StudentController::class, 'subjects'])->name('student.subjects');
    Route::get('/schedule', [StudentController::class, 'schedule'])->name('student.schedule');
    Route::get('/enrollment-status', [StudentController::class, 'enrollmentStatus'])->name('student.enrollment-status');
    Route::post('/student/update-info/{id}', [StudentsController::class, 'updateInfo'])
        ->name('student.updateInfo');
    Route::put('students_registration/{id}', [RegistrationController::class, 'update'])->name('student.update.form');
    Route::get('/student/download-enrollment-form', [StudentController::class, 'downloadEnrollmentForm'])
        ->name('student.downloadEnrollmentForm');
});

// Mail Routes
Route::get('send-mail', [MailController::class, 'index']);
Route::get('send-registration-mail/{id}', [MailController::class, 'sendRegistrationEmail']);

// Admin Routes
Route::prefix('admin')->middleware([CheckUserRole::class.':web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/pdf', [DashboardController::class, 'downloadPdf'])->name('dashboard.pdf');

    Route::get('/get-registration/{id}', [StudentController::class, 'getRegistration']);
    Route::prefix('students_registration')->group(function () {
        Route::get('/', [RegistrationController::class, 'index'])->name('students_registration.index');
        Route::get('/create', [RegistrationController::class, 'create'])->name('students_registration.create');
        Route::post('/store', [RegistrationController::class, 'store'])->name('students_registration.store');
        Route::get('/{id}/edit', [RegistrationController::class, 'edit'])->name('students_registration.edit');
        Route::put('/{id}', [RegistrationController::class, 'update'])->name('students_registration.update');
        Route::delete('/{id}', [RegistrationController::class, 'destroy'])->name('students_registration.destroy');
        Route::get('/export/excel', [RegistrationController::class, 'exportExcel'])->name('students_registration.export.excel');
        Route::get('/export/pdf', [RegistrationController::class, 'exportPDF'])->name('students_registration.export.pdf');
        Route::get('/export/doc', [RegistrationController::class, 'exportDoc'])->name('students_registration.export.doc');
    });

    Route::resource('students', StudentController::class);

    Route::prefix('rooms')->group(function () {
        Route::get('/', [RoomController::class, 'index'])->name('rooms.index');
        Route::get('/create', [RoomController::class, 'create'])->name('rooms.create');
        Route::post('/store', [RoomController::class, 'store'])->name('rooms.store');
        Route::get('/{id}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::put('/{id}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/{id}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    });

    Route::resource('strands', StrandController::class);

    Route::prefix('schedule')->name('schedule.')->group(function () {
        // Core CRUD
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::get('/create', [ScheduleController::class, 'create'])->name('create');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::get('/{schedule}/edit', [ScheduleController::class, 'edit'])->name('edit');
        Route::put('/{schedule}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('destroy');

        // for dynamic dropdowns when creating
        Route::get('/filter', [ScheduleController::class, 'filter'])->name('schedule.filter');

        // Grid support (AJAX)
        // Route::get('/{schedule}/data', [ScheduleController::class, 'getData'])->name('data');
        // Route::get('/filter/available', [ScheduleController::class, 'getAvailableOptions'])->name('filter');

        // Viewing filters
        // Route::get('/section/{id}', [ScheduleController::class, 'viewBySection'])->name('section');
        // Route::get('/teacher/{id}', [ScheduleController::class, 'viewByTeacher'])->name('teacher');

        // Draft utilities
        // Route::post('/generate-draft', [ScheduleController::class, 'generateDraft'])->name('generateDraft');
        // Route::post('/finalize', [ScheduleController::class, 'finalize'])->name('finalize');
        // Route::delete('/clear-drafts', [ScheduleController::class, 'clearDrafts'])->name('clearDrafts');
    });

    Route::resource('teachers', TeacherController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('subjects', SubjectController::class);

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/users/report/excel', [UserController::class, 'reportExcel'])->name('users.report.excel');
    Route::get('/users/report/pdf', [UserController::class, 'reportPdf'])->name('users.report.pdf');
    Route::get('/users/report/word', [UserController::class, 'reportCsv'])->name('users.report.word');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// public new student and old student can access
Route::get('/enroll', [PublicStudentRegistrationController::class, 'student_register'])->name('student_register.form');
Route::post('/public_student/store', [PublicStudentRegistrationController::class, 'store'])->name('students_register.store');
Route::get('/cities/{province_code}', function ($province_code) {
    return City::where('province_code', $province_code)
        ->orderBy('city_name')
        ->get();
});
Route::get('/barangays/{city_code}', function ($city_code) {
    return Barangay::where('city_code', $city_code)
        ->orderBy('brgy_name')
        ->get();
});
Route::get('/schools/search', function (Request $request) {
    $term = $request->query('term', '');

    $schools = School::where('school_name', 'like', "%{$term}%")
        ->whereIn('curricular_offering', [
            'JHS with SHS',
            'ES and JHS (K to 10)',
            'All Offering (K to 12)',
        ])
        ->orderBy('school_name')
        ->limit(20)
        ->get(['beis_id', 'school_name', 'municipality'])
        ->map(function ($school) {
            return [
                'id' => (string) $school->beis_id,
                'name' => $school->school_name,
                'municipality' => $school->municipality,
            ];
        });

    return response()->json($schools);
});

Route::get('/schools/{id}', function ($id) {
    $school = School::where('beis_id', $id)
        ->select('beis_id as id', 'school_name as name', 'municipality')
        ->first();

    if (! $school) {
        return response()->json(['error' => 'Not found'], 404);
    }

    return response()->json($school);
});

Route::post('/check-email', [PublicStudentRegistrationController::class, 'checkEmail'])
    ->name('check.email');

// public student payment form
Route::get('/public_payment/create', [PublicPaymentController::class, 'public_create'])->name('students_payment.create');
Route::post('/public_payment/store', [PublicPaymentController::class, 'store'])->name('students_payment.store');

Route::get('/sw.js', function () {
    return response(file_get_contents(public_path('sw.js')), 200)
        ->header('Content-Type', 'application/javascript');
});

Route::get('/manifest.json', function () {
    return response(file_get_contents(public_path('manifest.json')), 200)
        ->header('Content-Type', 'application/json');
});
