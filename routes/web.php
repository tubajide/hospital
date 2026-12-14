<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOperationsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClinicalCareController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PatientController;
use App\Models\Announcement;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $doctors = User::with('doctorProfile')
        ->where('role', 'doctor')
        ->orderBy('name')
        ->limit(4)
        ->get();

    $announcements = Announcement::where('is_active', true)
        ->whereIn('audience', ['public', 'all'])
        ->latest('published_at')
        ->limit(3)
        ->get();

    $stats = [
        'doctors' => User::where('role', 'doctor')->count(),
        'departments' => DoctorProfile::distinct('department')->count('department'),
        'patients' => User::where('role', 'patient')->count(),
    ];

    return view('landing', compact('doctors', 'announcements', 'stats'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    Route::put('/password/change', [PasswordController::class, 'update'])->name('password.change.update');
    Route::post('/notifications/read-all', [ClinicalCareController::class, 'markNotificationsRead'])->name('notifications.read');

    Route::get('/print/prescription/{prescription}', [ClinicalCareController::class, 'printPrescription'])->name('print.prescription');
    Route::get('/print/appointment/{appointment}', [ClinicalCareController::class, 'printAppointment'])->name('print.appointment');
    Route::get('/print/invoice/{invoice}', [ClinicalCareController::class, 'printInvoice'])->name('print.invoice');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/doctors', [AdminController::class, 'doctors'])->name('doctors');
        Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
        Route::patch('/doctors/{user}', [AdminController::class, 'updateDoctor'])->name('doctors.update');
        Route::get('/patients', [AdminController::class, 'patients'])->name('patients');
        Route::post('/patients', [AdminController::class, 'storePatient'])->name('patients.store');
        Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
        Route::patch('/appointments/{appointment}', [AdminController::class, 'updateAppointment'])->name('appointments.update');
        Route::get('/records', [AdminController::class, 'records'])->name('records');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/admin', [AdminController::class, 'storeAdmin'])->name('users.store-admin');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Extended Hospital Operations
        Route::get('/wards', [AdminOperationsController::class, 'wards'])->name('wards');
        Route::patch('/wards/beds/{bed}', [AdminOperationsController::class, 'updateBed'])->name('wards.bed.update');
        Route::get('/billing', [AdminOperationsController::class, 'billing'])->name('billing');
        Route::post('/billing', [AdminOperationsController::class, 'storeInvoice'])->name('billing.store');
        Route::patch('/billing/{invoice}', [AdminOperationsController::class, 'updateInvoice'])->name('billing.update');
        Route::get('/pharmacy', [AdminOperationsController::class, 'pharmacy'])->name('pharmacy');
        Route::post('/pharmacy', [AdminOperationsController::class, 'storeMedication'])->name('pharmacy.store');
        Route::patch('/pharmacy/{medication}', [AdminOperationsController::class, 'updateStock'])->name('pharmacy.update');
        Route::get('/announcements', [AdminOperationsController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [AdminOperationsController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::patch('/announcements/{announcement}/toggle', [AdminOperationsController::class, 'toggleAnnouncement'])->name('announcements.toggle');
        Route::delete('/announcements/{announcement}', [AdminOperationsController::class, 'destroyAnnouncement'])->name('announcements.destroy');
        Route::get('/export/{type}', [AdminOperationsController::class, 'exportCsv'])->name('export');
    });

Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth', 'role:doctor'])
    ->group(function () {
        Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
        Route::patch('/appointments/{appointment}', [DoctorController::class, 'updateAppointment'])->name('appointments.update');
        Route::get('/patients', [DoctorController::class, 'patients'])->name('patients');
        Route::get('/prescriptions', [DoctorController::class, 'prescriptions'])->name('prescriptions');
        Route::post('/prescriptions', [DoctorController::class, 'storePrescription'])->name('prescriptions.store');
        Route::patch('/prescriptions/{prescription}/status', [DoctorController::class, 'updatePrescriptionStatus'])->name('prescriptions.status');
        Route::get('/records', [DoctorController::class, 'records'])->name('records');
        Route::post('/records', [DoctorController::class, 'storeRecord'])->name('records.store');
        Route::get('/profile', [DoctorController::class, 'profile'])->name('profile');
        Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');

        // Extended Doctor Clinical Tools
        Route::get('/labs', [ClinicalCareController::class, 'doctorLabs'])->name('labs');
        Route::post('/labs', [ClinicalCareController::class, 'storeLabOrder'])->name('labs.store');
        Route::patch('/labs/{labOrder}', [ClinicalCareController::class, 'updateLabOrder'])->name('labs.update');
        Route::get('/milestones', [ClinicalCareController::class, 'doctorMilestones'])->name('milestones');
        Route::post('/milestones', [ClinicalCareController::class, 'storeMilestone'])->name('milestones.store');
        Route::get('/wards', [ClinicalCareController::class, 'doctorWards'])->name('wards');
        Route::patch('/wards/beds/{bed}', [ClinicalCareController::class, 'admitToBed'])->name('wards.admit');
    });

Route::prefix('patient')
    ->name('patient.')
    ->middleware(['auth', 'role:patient'])
    ->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
        Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
        Route::patch('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::get('/prescriptions', [PatientController::class, 'prescriptions'])->name('prescriptions');
        Route::patch('/prescriptions/{prescription}/refill', [PatientController::class, 'requestRefill'])->name('prescriptions.refill');
        Route::get('/records', [PatientController::class, 'records'])->name('records');
        Route::get('/doctors', [PatientController::class, 'doctors'])->name('doctors');
        Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
        Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');

        // Extended Patient Features
        Route::get('/timeline', [ClinicalCareController::class, 'patientTimeline'])->name('timeline');
        Route::get('/billing', [ClinicalCareController::class, 'patientBilling'])->name('billing');
    });
