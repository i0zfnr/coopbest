<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AhliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OperationsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('auth.dashboard');
Route::get('/dashboard/chart-data', [AuthController::class, 'dashboardChartData'])->name('auth.dashboard.chart-data');
Route::get('/student/profile', [AuthController::class, 'studentProfile'])->name('student.profile');
Route::get('/student/tempahan', [OperationsController::class, 'studentOrders'])->name('student.tempahan.index');
Route::post('/student/tempahan', [OperationsController::class, 'storeStudentOrder'])->name('student.tempahan.store');

Route::get('/admin/users', [AdminProfileController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/students', [AdminProfileController::class, 'students'])->name('admin.users.students');
Route::get('/admin/users/staff', [AdminProfileController::class, 'staff'])->name('admin.users.staff');
Route::get('/admin/users/{type}/create', [AdminProfileController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users/students', [AdminProfileController::class, 'storeStudent'])->name('admin.users.students.store');
Route::post('/admin/users/staff', [AdminProfileController::class, 'storeStaff'])->name('admin.users.staff.store');
Route::get('/admin/users/{type}/{id}/edit', [AdminProfileController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{type}/{id}', [AdminProfileController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{type}/{id}', [AdminProfileController::class, 'destroy'])->name('admin.users.destroy');

Route::get('/admin/ahli', [AhliController::class, 'index'])->name('admin.ahli.index');
Route::post('/admin/ahli/import', [AhliController::class, 'import'])->name('admin.ahli.import');

Route::get('/staff/tempahan', [OperationsController::class, 'tempahan'])->name('staff.tempahan.index');
Route::put('/staff/tempahan/{id}', [OperationsController::class, 'updateTempahan'])->name('staff.tempahan.update');
Route::delete('/staff/tempahan/{id}', [OperationsController::class, 'destroyTempahan'])->name('staff.tempahan.destroy');
Route::get('/staff/stok', [OperationsController::class, 'stok'])->name('staff.stok.index');
Route::post('/staff/stok', [OperationsController::class, 'storeStok'])->name('staff.stok.store');
Route::put('/staff/stok/{id}', [OperationsController::class, 'updateStok'])->name('staff.stok.update');
Route::delete('/staff/stok/{id}', [OperationsController::class, 'destroyStok'])->name('staff.stok.destroy');
Route::get('/staff/jualan', [OperationsController::class, 'jualan'])->name('staff.jualan.index');
Route::post('/staff/jualan', [OperationsController::class, 'storeJualan'])->name('staff.jualan.store');

Route::get('/admin/vendors', [OperationsController::class, 'vendors'])->name('admin.vendors.index');
Route::post('/admin/vendors', [OperationsController::class, 'storeVendor'])->name('admin.vendors.store');
Route::put('/admin/vendors/{id}', [OperationsController::class, 'updateVendor'])->name('admin.vendors.update');
Route::delete('/admin/vendors/{id}', [OperationsController::class, 'destroyVendor'])->name('admin.vendors.destroy');
Route::get('/admin/pembayaran', [OperationsController::class, 'payments'])->name('admin.pembayaran.index');
Route::post('/admin/pembayaran', [OperationsController::class, 'storePayment'])->name('admin.pembayaran.store');
Route::get('/admin/saham', [OperationsController::class, 'saham'])->name('admin.saham.index');
Route::post('/admin/saham', [OperationsController::class, 'storeSaham'])->name('admin.saham.store');
Route::put('/admin/saham/{saham}', [OperationsController::class, 'updateSaham'])->name('admin.saham.update');
Route::delete('/admin/saham/{saham}', [OperationsController::class, 'destroySaham'])->name('admin.saham.destroy');
Route::get('/admin/reports', [OperationsController::class, 'reports'])->name('admin.reports.index');
Route::get('/rules', [OperationsController::class, 'rules'])->name('rules.index');
