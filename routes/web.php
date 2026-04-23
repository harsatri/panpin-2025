<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [AuthController::class, 'showLoginForm']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware(['auth', 'check.user.status'])->group(function () {
    // Dashboard & Profile - All authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [UserController::class, 'updateAvatar'])->name('profile.avatar.update');

    // Auth specific
    Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/media/{media}/download', [MediaController::class, 'download'])->name('media.download');

    // ===== PEMILIK ONLY ROUTES =====
    Route::middleware('role:pemilik')->group(function () {
        // User Management - exclude show(), only index/create/store/edit/update/destroy
        Route::resource('users', UserManagementController::class, ['except' => ['show']]);

        // Finance - pemilik only (index, summary, report)
        Route::prefix('finances')->name('finances.')->group(function () {
            Route::get('/', [FinanceController::class, 'index'])->name('index');
            Route::get('/summary', [FinanceController::class, 'summary'])->name('summary');
            Route::get('/report', [FinanceController::class, 'report'])->name('report');
            // NOTE: export route moved to kasir+pemilik group so kasir can export as well
        });

        // Service gallery upload (Phase 3.2)
        Route::post('/services/{service}/images', [ServiceController::class, 'uploadImage'])
            ->name('services.images.store');
        Route::delete('/services/{service}/images/{media}', [ServiceController::class, 'destroyImage'])
            ->name('services.images.destroy');
    });

    // ===== KASIR + PEMILIK ROUTES =====
    Route::middleware('role:kasir,pemilik,teknisi')->group(function () {
        // Services - full resource
        Route::resource('services', ServiceController::class);

        // Transactions - full resource
        Route::resource('transactions', TransactionController::class);
        Route::post('/transactions/{transaction}/mark-ready', [TransactionController::class, 'markReady'])->name('transactions.mark-ready');
        Route::post('/transactions/{transaction}/mark-done', [TransactionController::class, 'markDone'])->name('transactions.mark-done');

        // Transaction photo upload (Phase 3.2)
        Route::post('/transactions/{transaction}/photos', [TransactionController::class, 'uploadPhoto'])->name('transactions.photos.store');
        Route::delete('/transactions/{transaction}/photos/{media}', [TransactionController::class, 'destroyPhoto'])->name('transactions.photos.destroy');

        // Finance export accessible to kasir and pemilik
        Route::post('/finances/export', [FinanceController::class, 'export'])->name('finances.export');
        Route::get('/finances/export', [FinanceController::class, 'export'])->name('finances.export.get');
    });

    // ===== PROFILE LOGO UPLOAD (PEMILIK ONLY) =====
    Route::middleware('role:pemilik')->group(function () {
        Route::post('/profile/logo', [UserController::class, 'uploadLogo'])->name('profile.logo.store');
        Route::delete('/profile/logo/{media}', [UserController::class, 'destroyLogo'])->name('profile.logo.destroy');
    });

    Route::get('/test-speed', function () {
        $start = microtime(true);

        // Test query
        $transactions = \App\Models\Transaction::take(10)->get();

        $queryTime = microtime(true) - $start;

        return response()->json([
            'query_time' => round($queryTime * 1000, 2).' ms',
            'data_count' => $transactions->count(),
            'memory_usage' => round(memory_get_usage() / 1024 / 1024, 2).' MB',
        ]);
    });

    Route::get('/monitoring', [App\Http\Controllers\MonitoringController::class, 'index'])
        ->middleware('role:pemilik')
        ->name('monitoring.index');
});
