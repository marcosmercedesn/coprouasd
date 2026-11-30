<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanPaymentController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsAccountController;
use App\Http\Controllers\ThemeController;
use App\Livewire\AuditLog;
use App\Livewire\Cooperatives;
use App\Livewire\Dashboard;
use App\Livewire\Documents;
use App\Livewire\Loans;
use App\Livewire\Members;
use App\Livewire\Savings;
use App\Livewire\Scores;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/acceso', [AuthController::class, 'create'])->name('login');
    Route::post('/acceso', [AuthController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'destroy'])->name('logout');
    Route::put('/preferencias/tema', [ThemeController::class, 'update'])->name('theme.update');
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::middleware('role:platform_admin,cooperative_admin,loan_officer,cashier,auditor,member')->group(function () {
        Route::get('/socios', Members::class)->name('members');
        Route::get('/socios/{membership}', [MemberController::class, 'show'])->name('members.show');
    });
    Route::put('/socios/{membership}', [MemberController::class, 'update'])->middleware('role:cooperative_admin,platform_admin')->name('members.update');
    Route::post('/socios/{membership}/notas', [MemberController::class, 'storeNote'])->middleware('role:cooperative_admin,loan_officer')->name('members.notes.store');
    Route::middleware('role:cooperative_admin,cashier,auditor,member')->group(function () {
        Route::get('/ahorros', Savings::class)->name('savings');
        Route::get('/ahorros/{account}', [SavingsAccountController::class, 'show'])->name('savings.show');
        Route::get('/ahorros/{account}/estado.pdf', [PdfController::class, 'statement'])->name('pdf.statement');
    });
    Route::middleware('role:cooperative_admin,loan_officer,cashier,auditor,member')->group(function () {
        Route::get('/prestamos', Loans::class)->name('loans');
        Route::get('/prestamos/{loan}', [LoanController::class, 'show'])->name('loans.show');
        Route::get('/prestamos/{loan}/cuotas.pdf', [PdfController::class, 'schedule'])->name('pdf.schedule');
    });
    Route::middleware('role:cooperative_admin,cashier')->group(function () {
        Route::get('/cobros', [LoanPaymentController::class, 'index'])->name('collections.index');
        Route::post('/cobros/{loan}', [LoanPaymentController::class, 'store'])->name('collections.store');
        Route::post('/prestamos/{loan}/pagos', [LoanPaymentController::class, 'store'])->name('loans.payments.store');
    });
    Route::get('/score', Scores::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('scores');
    Route::get('/auditoria', AuditLog::class)->middleware('role:cooperative_admin,auditor')->name('audit');
    Route::get('/usuarios', Users::class)->middleware('role:cooperative_admin')->name('users');
    Route::get('/documentos', Documents::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('documents');
    Route::get('/documentos/{document}/descargar', [DocumentController::class, 'download'])->name('documents.download');
    Route::middleware('role:cooperative_admin,auditor')->group(function () {
        Route::get('/reportes', [ReportController::class, 'index'])->name('reports');
        Route::get('/reportes/cartera.csv', [ReportController::class, 'export'])->name('reports.export');
    });
    Route::get('/cooperativas', Cooperatives::class)->middleware('role:platform_admin')->name('cooperatives');
});
