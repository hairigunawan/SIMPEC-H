<?php

use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMachineController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminRegionController;
use App\Http\Controllers\AdminRentalController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminTariffController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\FarmerAuthController;
use App\Http\Controllers\FarmerDashboardController;
use App\Http\Controllers\FarmerPasswordResetController;
use App\Http\Controllers\FarmerPaymentController;
use App\Http\Controllers\FarmerRegistrationController;
use App\Http\Controllers\FonnteWebhookController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\SupervisorAuthController;
use App\Http\Controllers\SupervisorDashboardController;
use App\Http\Controllers\SupervisorFinanceController;
use App\Http\Controllers\SupervisorHarvestController;
use App\Http\Controllers\SupervisorMachineController;
use App\Http\Controllers\SupervisorPaymentController;
use App\Http\Controllers\SupervisorRentalController;
use App\Http\Controllers\SupervisorStaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

if (app()->isLocal()) {
    Route::view('/ui-kit', 'ui-kit')->name('ui-kit');
}

Route::post('/webhooks/whatsapp/fonnte/{secret}', [FonnteWebhookController::class, 'receive'])
    ->name('fonnte.webhook.receive');

Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'receive'])
    ->name('midtrans.webhook');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('login.store');

    Route::middleware(['auth', 'can:access-admin'])->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
        Route::get('/accounts/create', [AdminAccountController::class, 'create'])->name('accounts.create');
        Route::post('/accounts', [AdminAccountController::class, 'store'])->name('accounts.store');
        Route::get('/accounts/{account}/edit', [AdminAccountController::class, 'edit'])->name('accounts.edit');
        Route::put('/accounts/{account}', [AdminAccountController::class, 'update'])->name('accounts.update');
        Route::patch('/accounts/{account}/status', [AdminAccountController::class, 'toggleStatus'])->name('accounts.status');
        Route::get('/regions', [AdminRegionController::class, 'index'])->name('regions.index');
        Route::get('/tariffs', [AdminTariffController::class, 'index'])->name('tariffs.index');
        Route::post('/tariffs', [AdminTariffController::class, 'store'])->name('tariffs.store');
        Route::get('/machines', [AdminMachineController::class, 'index'])->name('machines.index');
        Route::post('/machines', [AdminMachineController::class, 'store'])->name('machines.store');
        Route::put('/machines/{machine}', [AdminMachineController::class, 'update'])->name('machines.update');
        Route::get('/rentals/create', [AdminRentalController::class, 'create'])->name('rentals.create');
        Route::post('/rentals', [AdminRentalController::class, 'store'])->name('rentals.store');
        Route::get('/rentals/export', [AdminRentalController::class, 'export'])->name('rentals.export');
        Route::get('/rentals/{rental}/bukti', [AdminRentalController::class, 'proof'])->name('rentals.proof');
        Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});

Route::prefix('pengawas')->name('supervisor.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [SupervisorAuthController::class, 'create'])->name('login');
        Route::post('/login', [SupervisorAuthController::class, 'store'])
            ->middleware('throttle:supervisor-login')
            ->name('login.store');
    });

    Route::middleware(['auth', 'can:access-supervisor'])->group(function () {
        Route::get('/regions', [AdminRegionController::class, 'index'])->name('regions.index');
        Route::get('/dashboard', SupervisorDashboardController::class)->name('dashboard');
        Route::get('/pemanenan', [SupervisorHarvestController::class, 'index'])->name('harvests.index');
        Route::patch('/pemanenan/{harvestRequest}/setujui', [SupervisorHarvestController::class, 'approve'])->name('harvests.approve');
        Route::patch('/pemanenan/{harvestRequest}/tolak', [SupervisorHarvestController::class, 'reject'])->name('harvests.reject');
        Route::get('/jadwal', [SupervisorHarvestController::class, 'schedule'])->name('harvests.schedule');
        Route::post('/jadwal', [SupervisorHarvestController::class, 'storeSchedule'])->name('harvests.schedule.store');
        Route::patch('/jadwal/{harvestRequest}/ubah', [SupervisorHarvestController::class, 'updateSchedule'])->name('harvests.schedule.update');
        Route::patch('/jadwal/{harvestRequest}/selesai', [SupervisorHarvestController::class, 'complete'])->name('harvests.complete');
        Route::get('/keuangan', [SupervisorFinanceController::class, 'index'])->name('finance.index');
        Route::get('/keuangan/export', [SupervisorFinanceController::class, 'export'])->name('finance.export');
        Route::patch('/penyewaan/{rental}/selesai', [SupervisorRentalController::class, 'complete'])->name('rentals.complete');
        Route::patch('/penyewaan/{rental}/konfirmasi-langsung', [SupervisorRentalController::class, 'konfirmasiLangsung'])->name('rentals.konfirmasi-langsung');
        Route::patch('/penyewaan/{rental}/sengketa', [SupervisorRentalController::class, 'sengketa'])->name('rentals.sengketa');
        Route::get('/penyewaan/{rental}/bukti', [SupervisorRentalController::class, 'proof'])->name('rentals.proof');
        Route::get('/alat', [SupervisorMachineController::class, 'index'])->name('machines.index');
        Route::patch('/alat/{machine}/status', [SupervisorMachineController::class, 'updateStatus'])->name('machines.status');
        Route::post('/alat/tutup-hari-kerja', [SupervisorMachineController::class, 'storeTutupHariKerja'])->name('machines.tutup-hari-kerja');
        Route::get('/staf-alat', [SupervisorStaffController::class, 'index'])->name('staff.index');
        Route::post('/staf-alat', [SupervisorStaffController::class, 'store'])->name('staff.store');
        Route::put('/staf-alat/{staff}', [SupervisorStaffController::class, 'update'])->name('staff.update');
        Route::patch('/staf-alat/{staff}/status', [SupervisorStaffController::class, 'toggleStatus'])->name('staff.status');
        Route::get('/pembayaran', [SupervisorPaymentController::class, 'index'])->name('payments.index');
        Route::patch('/pembayaran/{rental}/lunas', [SupervisorPaymentController::class, 'markPaid'])->name('payments.paid');
        Route::post('/logout', [SupervisorAuthController::class, 'destroy'])->name('logout');
    });
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [FarmerAuthController::class, 'create'])->name('login');
    Route::post('/login', [FarmerAuthController::class, 'store'])->name('login.store');
    Route::get('/lupa-password', [FarmerPasswordResetController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [FarmerPasswordResetController::class, 'send'])
        ->middleware('throttle:farmer-password-reset-request')
        ->name('password.send');
    Route::get('/ubah-password/{token}', [FarmerPasswordResetController::class, 'show'])
        ->middleware('signed:relative')
        ->name('password.reset');
    Route::post('/ubah-password/{token}', [FarmerPasswordResetController::class, 'update'])
        ->middleware(['signed:relative', 'throttle:farmer-password-reset-update'])
        ->name('password.update');
    Route::get('/daftar', [FarmerRegistrationController::class, 'create'])->name('register');
    Route::post('/daftar', [FarmerRegistrationController::class, 'store'])
        ->middleware('throttle:farmer-registration')
        ->name('register.store');
    Route::get('/daftar/verifikasi', [FarmerRegistrationController::class, 'showOtp'])->name('register.otp');
    Route::post('/daftar/verifikasi', [FarmerRegistrationController::class, 'verify'])
        ->middleware('throttle:farmer-otp-verify')
        ->name('register.verify');
    Route::post('/daftar/kirim-ulang', [FarmerRegistrationController::class, 'resend'])
        ->middleware('throttle:farmer-otp-resend')
        ->name('register.resend');
});

Route::post('/logout', [FarmerAuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard/petani', [FarmerDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard.farmer');

Route::post('/dashboard/pengajuan-panen', [FarmerDashboardController::class, 'storeHarvestRequest'])
    ->middleware('auth')
    ->name('farmer.harvests.store');

Route::post('/dashboard/pengajuan-panen/{rental}/konfirmasi-karung', [FarmerDashboardController::class, 'konfirmasiKarung'])
    ->middleware('auth')
    ->name('farmer.karung.konfirmasi');

Route::post('/dashboard/pembayaran/{rental}', [FarmerPaymentController::class, 'store'])
    ->middleware('auth')
    ->name('farmer.payments.pay');
