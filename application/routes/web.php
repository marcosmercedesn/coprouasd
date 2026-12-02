<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashReportController;
use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanPaymentController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberCorrectionController;
use App\Http\Controllers\MemberDepartureController;
use App\Http\Controllers\PasswordSetupController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsAccountController;
use App\Http\Controllers\ThemeController;
use App\Http\Middleware\EnsureActiveUser;
use App\Livewire\AuditLog;
use App\Livewire\Cooperatives;
use App\Livewire\Dashboard;
use App\Livewire\Documents;
use App\Livewire\LoanProducts;
use App\Livewire\Loans;
use App\Livewire\Members;
use App\Livewire\Savings;
use App\Livewire\Scores;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/acceso', [AuthController::class, 'create'])->name('login');
    Route::post('/acceso', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/acceso/configurar/{token}', [PasswordSetupController::class, 'show'])->name('password.setup');
    Route::post('/acceso/configurar/{token}', [PasswordSetupController::class, 'update'])->middleware('throttle:10,1')->name('password.setup.update');
});
Route::middleware(['auth', EnsureActiveUser::class])->group(function () {
    Route::post('/salir', [AuthController::class, 'destroy'])->name('logout');
    Route::put('/preferencias/tema', [ThemeController::class, 'update'])->name('theme.update');
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/socios/desvinculaciones', [MemberDepartureController::class, 'index'])->middleware('role:cooperative_admin,auditor')->name('members.departure.index');
    Route::middleware('role:platform_admin,cooperative_admin,loan_officer,cashier,auditor,member')->group(function () {
        Route::get('/socios', Members::class)->name('members');
        Route::get('/socios/{membership}', [MemberController::class, 'show'])->name('members.show');
    });
    Route::put('/socios/{membership}', [MemberController::class, 'update'])->middleware('role:cooperative_admin,platform_admin')->name('members.update');
    Route::post('/socios/{membership}/estado', [MemberController::class, 'changeStatus'])->middleware('role:cooperative_admin')->name('members.status');
    Route::get('/socios/{membership}/desvinculacion', [MemberDepartureController::class, 'show'])->middleware('role:cooperative_admin,auditor,member')->name('members.departure.show');
    Route::post('/socios/{membership}/desvinculacion', [MemberDepartureController::class, 'store'])->middleware('role:member')->name('members.departure.store');
    Route::post('/socios/{membership}/desvinculacion/{departure}', [MemberDepartureController::class, 'resolve'])->middleware('role:cooperative_admin')->name('members.departure.resolve');
    Route::post('/socios/{membership}/correcciones', [MemberCorrectionController::class, 'store'])->middleware('role:member')->name('members.corrections.store');
    Route::post('/socios/{membership}/correcciones/{correction}', [MemberCorrectionController::class, 'resolve'])->middleware('role:cooperative_admin')->name('members.corrections.resolve');
    Route::post('/socios/{membership}/notas', [MemberController::class, 'storeNote'])->middleware('role:cooperative_admin,loan_officer')->name('members.notes.store');
    Route::middleware('role:cooperative_admin,cashier,auditor,member')->group(function () {
        Route::get('/ahorros', Savings::class)->name('savings');
        Route::get('/ahorros/{account}', [SavingsAccountController::class, 'show'])->name('savings.show');
        Route::get('/ahorros/{account}/estado.pdf', [PdfController::class, 'statement'])->name('pdf.statement');
        Route::get('/ahorros/{account}/movimientos/{transaction}/comprobante.pdf', [PdfController::class, 'savingsReceipt'])->name('pdf.savings.receipt');
    });
    Route::middleware('role:cooperative_admin,cashier')->group(function () {
        Route::get('/ahorros/{account}/retiros', [SavingsAccountController::class, 'withdrawals'])->name('savings.withdrawals.index');
        Route::post('/ahorros/{account}/retiros', [SavingsAccountController::class, 'withdraw'])->name('savings.withdrawals.store');
    });
    Route::post('/ahorros/{account}/movimientos/{transaction}/reversar', [SavingsAccountController::class, 'reverse'])->middleware('role:cooperative_admin')->name('savings.reverse');
    Route::middleware('role:cooperative_admin,loan_officer,cashier,auditor,member')->group(function () {
        Route::get('/prestamos', Loans::class)->name('loans');
        Route::get('/prestamos/solicitudes/{application}', [CreditApplicationController::class, 'show'])->name('loans.applications.show');
        Route::post('/prestamos/solicitudes/{application}', [CreditApplicationController::class, 'update'])->name('loans.applications.update');
        Route::get('/prestamos/{loan}', [LoanController::class, 'show'])->name('loans.show');
        Route::get('/prestamos/{loan}/cuotas.pdf', [PdfController::class, 'schedule'])->name('pdf.schedule');
        Route::get('/prestamos/{loan}/desembolso.pdf', [PdfController::class, 'disbursementReceipt'])->name('pdf.loan.disbursement');
        Route::get('/prestamos/{loan}/pagos/{payment}/comprobante.pdf', [PdfController::class, 'paymentReceipt'])->name('pdf.loan.payment.receipt');
    });
    Route::middleware('role:cooperative_admin,cashier')->group(function () {
        Route::get('/cobros', [LoanPaymentController::class, 'index'])->name('collections.index');
        Route::post('/cobros/{loan}', [LoanPaymentController::class, 'store'])->name('collections.store');
        Route::post('/prestamos/{loan}/pagos', [LoanPaymentController::class, 'store'])->name('loans.payments.store');
    });
    Route::post('/prestamos/{loan}/pagos/{payment}/reversar', [LoanPaymentController::class, 'reverse'])->middleware('role:cooperative_admin')->name('loans.payments.reverse');
    Route::get('/score', Scores::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('scores');
    Route::get('/auditoria', AuditLog::class)->middleware('role:cooperative_admin,auditor')->name('audit');
    Route::get('/usuarios', Users::class)->middleware('role:cooperative_admin')->name('users');
    Route::get('/productos-de-prestamo', LoanProducts::class)->middleware('role:cooperative_admin')->name('loan-products');
    Route::get('/documentos', Documents::class)->middleware('role:cooperative_admin,loan_officer,auditor,member')->name('documents');
    Route::get('/documentos/{document}/descargar', [DocumentController::class, 'download'])->name('documents.download');
    Route::middleware('role:cooperative_admin,auditor')->group(function () {
        Route::get('/reportes', [ReportController::class, 'index'])->name('reports');
        Route::get('/reportes/cartera.csv', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reportes/caja', [CashReportController::class, 'index'])->name('reports.cash');
        Route::get('/reportes/caja.csv', [CashReportController::class, 'export'])->name('reports.cash.export');
    });
    Route::get('/cooperativas', Cooperatives::class)->middleware('role:platform_admin')->name('cooperatives');
});
