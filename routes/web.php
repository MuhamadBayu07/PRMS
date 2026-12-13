
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionReportController;
use App\Http\Controllers\DailyProductionReportController;
use App\Http\Controllers\ExportReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserManagementController;

// Halaman utama dan login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Fitur yang dapat diakses Admin dan Operator
Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('operator.permission:dashboard')
        ->name('dashboard');

    // Halaman pemilihan produksi
    Route::get('/reports', [ProductionReportController::class, 'index'])
        ->middleware('operator.permission:reports')
        ->name('reports.index');

    // Halaman riwayat laporan
    Route::get('/reports/history', [ProductionReportController::class, 'history'])
        ->middleware('operator.permission:history')
        ->name('reports.history');

    // Detail laporan
    Route::get('/reports/history/{report}', [ProductionReportController::class, 'historyShow'])
        ->middleware('operator.permission:history')
        ->name('reports.history.show');

    // Form edit laporan
    Route::get('/reports/history/{report}/edit', [DailyProductionReportController::class, 'historyEdit'])
        ->middleware('operator.permission:history')
        ->name('reports.history.edit');

    // Penyimpanan perubahan laporan
    Route::put('/reports/history/{report}', [DailyProductionReportController::class, 'historyUpdate'])
        ->middleware('operator.permission:history')
        ->name('reports.history.update');

    // Ringkasan periode
    Route::get('/reports/summary', [ProductionReportController::class, 'summary'])
        ->middleware('operator.permission:reports')
        ->name('reports.summary');

    // Penyimpanan periode bulanan
    Route::post('/reports/months', [ProductionReportController::class, 'storeMonth'])
        ->middleware('operator.permission:reports')
        ->name('reports.months.store');

    // Form laporan produksi harian
    Route::get('/reports/months/{productionMonth}/daily/create', [DailyProductionReportController::class, 'create'])
        ->middleware('operator.permission:reports')
        ->name('reports.daily.create');

    // Penyimpanan laporan produksi harian
    Route::post('/reports/months/{productionMonth}/daily', [DailyProductionReportController::class, 'store'])
        ->middleware('operator.permission:reports')
        ->name('reports.daily.store');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Fitur khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    // Menyimpan pengaturan hak akses Operator
    Route::put('/settings/permissions', [SettingController::class, 'updatePermissions'])
        ->name('settings.permissions.update');

    // Manajemen Pengguna
    Route::prefix('/settings/users')->name('settings.users.')->group(function () {

        Route::get('/', [UserManagementController::class, 'index'])
            ->name('index');

        Route::get('/create', [UserManagementController::class, 'create'])
            ->name('create');

        Route::post('/', [UserManagementController::class, 'store'])
            ->name('store');

        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('edit');

        Route::put('/{user}', [UserManagementController::class, 'update'])
            ->name('update');

        Route::patch('/{user}/status', [UserManagementController::class, 'toggleStatus'])
            ->name('status');
    });

    // Export Excel
    Route::get('/reports/export', [ExportReportController::class, 'index'])
        ->name('reports.export');

    Route::get('/reports/export/preview', [ExportReportController::class, 'preview'])
        ->name('reports.export.preview');

    Route::get('/reports/export/download', [ExportReportController::class, 'download'])
        ->name('reports.export.download');
});
