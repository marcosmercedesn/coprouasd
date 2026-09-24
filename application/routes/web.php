<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ThemeController;
use App\Livewire\AuditLog;
use App\Livewire\Cooperatives;
use App\Livewire\Dashboard;
use App\Livewire\Documents;
use App\Livewire\Loans;
use App\Livewire\Members;
use App\Livewire\Reports;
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
    Route::get('/socios', Members::class)->middleware('role:platform_admin,cooperative_admin,loan_officer,cashier,auditor,member')->name('members');
    Route::get('/ahorros', Savings::class)->middleware('role:cooperative_admin,cashier,auditor,member')->name('savings');
    Route::get('/prestamos', Loans::class)->middleware('role:cooperative_admin,loan_officer,cashier,auditor,member')->name('loans');
    Route::get('/score', Scores::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('scores');
    Route::get('/auditoria', AuditLog::class)->middleware('role:cooperative_admin,auditor')->name('audit');
    Route::get('/usuarios', Users::class)->middleware('role:cooperative_admin')->name('users');
    Route::get('/documentos', Documents::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('documents');
    Route::get('/documentos/{document}/descargar', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/reportes', Reports::class)->middleware('role:cooperative_admin,auditor')->name('reports');
    Route::get('/reportes/cartera.csv', [ReportController::class, 'export'])->middleware('role:cooperative_admin,auditor')->name('reports.export');
    Route::get('/cooperativas', Cooperatives::class)->middleware('role:platform_admin')->name('cooperatives');
    Route::get('/ahorros/{account}/estado.pdf', [PdfController::class, 'statement'])->name('pdf.statement');
    Route::get('/prestamos/{loan}/cuotas.pdf', [PdfController::class, 'schedule'])->name('pdf.schedule');
});
