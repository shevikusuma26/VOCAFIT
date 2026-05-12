<?php

use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\ClassController as AdminClassController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\MembershipController as AdminMembershipController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\UpdateController as AdminUpdateController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Coach\ClassController as CoachClassController;
use App\Http\Controllers\Coach\DashboardController as CoachDashboardController;
use App\Http\Controllers\Member\AttendanceController as MemberAttendanceController;
use App\Http\Controllers\Member\BookingController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\MembershipController as MemberMembershipController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\QrCodeController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ===================== PUBLIC ROUTES =====================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/membership', [PublicController::class, 'membership'])->name('membership');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('fasilitas');
Route::get('/kelas', [PublicController::class, 'kelas'])->name('kelas');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'sendContact'])->name('contact.send');
Route::get('/update', [PublicController::class, 'update'])->name('update');
Route::get('/update/{slug}', [PublicController::class, 'updateShow'])->name('update.show');

// ===================== AUTH ROUTES =====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===================== MEMBER ROUTES =====================
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/membership', [MemberMembershipController::class, 'index'])->name('membership');
    Route::post('/membership/purchase', [MemberMembershipController::class, 'purchase'])->name('membership.purchase');
    Route::get('/attendance', [MemberAttendanceController::class, 'index'])->name('attendance');
    Route::get('/booking', [BookingController::class, 'index'])->name('booking');
    Route::post('/booking/{class}', [BookingController::class, 'book'])->name('booking.book');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/qrcode', [QrCodeController::class, 'show'])->name('qrcode');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/notification/{notification}/read', [ProfileController::class, 'markNotificationRead'])->name('notification.read');
    Route::get('/notifications', [ProfileController::class, 'notifications'])->name('notifications');
});

// ===================== COACH ROUTES =====================
Route::middleware(['auth', 'role:coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [CoachDashboardController::class, 'index'])->name('dashboard');
    Route::get('/classes', [CoachClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/{class}', [CoachClassController::class, 'show'])->name('classes.show');
    Route::post('/booking/{booking}/attend', [CoachClassController::class, 'markAttendance'])->name('booking.attend');
    Route::post('/booking/{booking}/absent', [CoachClassController::class, 'markAbsent'])->name('booking.absent');
    Route::post('/booking/{booking}/note', [CoachClassController::class, 'addNote'])->name('booking.note');
});

// ===================== ADMIN ROUTES =====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Members
    Route::get('/members', [AdminMemberController::class, 'index'])->name('members.index');
    Route::get('/members/{user}', [AdminMemberController::class, 'show'])->name('members.show');
    Route::post('/members/{user}/verify', [AdminMemberController::class, 'verify'])->name('members.verify');
    Route::post('/members/{user}/reject', [AdminMemberController::class, 'reject'])->name('members.reject');
    Route::post('/members/{user}/activate', [AdminMemberController::class, 'activate'])->name('members.activate');
    Route::post('/members/{user}/deactivate', [AdminMemberController::class, 'deactivate'])->name('members.deactivate');
    Route::delete('/members/{user}', [AdminMemberController::class, 'destroy'])->name('members.destroy');

    // Payments
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    // Membership Prices
    Route::get('/membership-prices', [AdminMembershipController::class, 'prices'])->name('membership.prices');
    Route::put('/membership-prices/{membershipPrice}', [AdminMembershipController::class, 'updatePrice'])->name('membership.prices.update');

    // Attendance
    Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scan', [AdminAttendanceController::class, 'scan'])->name('attendance.scan');
    Route::post('/attendance/qr', [AdminAttendanceController::class, 'processQr'])->name('attendance.qr');

    // Classes
    Route::resource('/classes', AdminClassController::class);

    // Equipments
    Route::resource('/equipments', AdminEquipmentController::class);

    // Updates / News
    Route::get('/updates', [AdminUpdateController::class, 'index'])->name('updates.index');
    Route::get('/updates/create', [AdminUpdateController::class, 'create'])->name('updates.create');
    Route::post('/updates', [AdminUpdateController::class, 'store'])->name('updates.store');
    Route::get('/updates/{update}/edit', [AdminUpdateController::class, 'edit'])->name('updates.edit');
    Route::put('/updates/{update}', [AdminUpdateController::class, 'update'])->name('updates.update');
    Route::delete('/updates/{update}', [AdminUpdateController::class, 'destroy'])->name('updates.destroy');
});
