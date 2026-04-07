<?php

use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventApprovalController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('public.events.index');
});

// Public Event Portal (No Auth)
Route::get('/events', [PublicEventController::class, 'index'])->name('public.events.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('public.events.show');
Route::get('/verify-certificate', [CertificateController::class, 'publicVerify'])->name('public.verification.page');
Route::get('/verify/{qrCode}', [CertificateController::class, 'verify'])->name('public.verification.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Event Management Routes
    Route::resource('manage/events', EventController::class)->except(['show']);
    Route::post('manage/events/{event}/duplicate', [EventController::class, 'duplicate'])->name('events.duplicate');
    
    // Approval Workflows (Admin / Kaprodi)
    Route::get('manage/events/{event}/review', [EventApprovalController::class, 'show'])->name('events.approval.show');
    Route::post('manage/events/{event}/submit', [EventApprovalController::class, 'submit'])->name('events.approval.submit');
    Route::post('manage/events/{event}/approve', [EventApprovalController::class, 'approve'])->name('events.approval.approve');
    Route::post('manage/events/{event}/reject', [EventApprovalController::class, 'reject'])->name('events.approval.reject');
    Route::post('manage/events/{event}/request-revision', [EventApprovalController::class, 'requestRevision'])->name('events.approval.revision');
    
    // Registration Routes
    Route::post('events/{event}/register', [RegistrationController::class, 'register'])->name('registrations.register');
    Route::post('registrations/{registration}/cancel', [RegistrationController::class, 'cancel'])->name('registrations.cancel');
    Route::post('registrations/{registration}/check-in', [RegistrationController::class, 'checkIn'])->name('registrations.checkin')->middleware('role:dosen,admin-kemahasiswaan');
    Route::get('manage/events/{event}/export', [RegistrationController::class, 'export'])->name('registrations.export')->middleware('role:dosen,admin-kemahasiswaan,super-admin');
    
    // Attendance Routes
    Route::get('manage/events/{event}/attendance', [AttendanceController::class, 'index'])->name('events.attendance.index');
    Route::post('manage/events/{event}/attendance/{user}', [AttendanceController::class, 'mark'])->name('events.attendance.mark');
    Route::delete('manage/events/{event}/attendance/{user}', [AttendanceController::class, 'unmark'])->name('events.attendance.unmark');
    
    // Certificate Routes
    Route::get('manage/certificates/design/{event}', [CertificateController::class, 'design'])->name('certificates.design');
    Route::post('manage/certificates/update/{event}', [CertificateController::class, 'updateTemplate'])->name('certificates.update');
    Route::post('manage/certificates/generate/{event}', [CertificateController::class, 'generate'])->name('certificates.generate');
    Route::post('manage/certificates/send/{event}', [CertificateController::class, 'send'])->name('certificates.send');

    // Reports (Super Admin / Admin)
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('role:super-admin,admin-kemahasiswaan');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export')->middleware('role:super-admin,admin-kemahasiswaan');

    // Room / Venue Management
    Route::resource('manage/rooms', RoomController::class)->middleware('role:super-admin,admin-kemahasiswaan');

    // Master Data Management
    Route::middleware('role:super-admin,admin-kemahasiswaan')->group(function () {
        Route::resource('manage/fakultas', FakultasController::class)->parameters(['fakultas' => 'fakultas']);
        Route::resource('manage/prodi', ProdiController::class)->parameters(['prodi' => 'prodi']);
        
        Route::get('manage/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('manage/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::patch('manage/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::patch('manage/users/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    });
});

require __DIR__.'/auth.php';
