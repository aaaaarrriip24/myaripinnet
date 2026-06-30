<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RouterController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth.session')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('routers', RouterController::class);
    Route::post('routers/{router}/test', [RouterController::class, 'test'])->name('routers.test');

    Route::resource('packages', PackageController::class)->except('show');

    Route::resource('customers', CustomerController::class);
    Route::post('customers/{customer}/provision', [CustomerController::class, 'provision'])->name('customers.provision');
    Route::post('customers/{customer}/isolate', [CustomerController::class, 'isolate'])->name('customers.isolate');
    Route::post('customers/{customer}/activate', [CustomerController::class, 'activate'])->name('customers.activate');

    Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::post('invoices/{invoice}/pay-link', [InvoiceController::class, 'payLink'])->name('invoices.paylink');

    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('logs', [LogController::class, 'index'])->name('logs.index');
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
