<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlantBatchController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\SensorHistoryController;
use App\Http\Controllers\ParameterTriggerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\InboxController as AdminInboxController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (HydroBot Final Version)
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN (Publik)
Route::get('/', function () {
    return view('welcome');
});

// 2. GATEKEEPER (Pintu Masuk Dashboard)
// Mengarahkan user ke halaman sesuai role (Admin/Petani/User)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. GRUP USER LOGIN (Semua Role punya akses Profile & Fitur Dasar)
Route::middleware('auth')->group(function () {
    
    // --- PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ====================================================
    // FITUR PETANI (Devices, Monitoring, Chat, Help)
    // ====================================================
    // Pengecekan role dilakukan di dalam Controller agar lebih aman
    
    // A. DEVICES & MONITORING
    Route::get('/devices', [DashboardController::class, 'devices'])->name('devices.index');
    
    // API AJAX (Untuk update tampilan tanpa refresh)
    Route::get('/dashboard/grid-only', [DashboardController::class, 'getBatchGrid'])->name('dashboard.grid');
    Route::get('/dashboard/alerts-only', [DashboardController::class, 'getAlerts'])->name('dashboard.alerts');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/harvest-history', [DashboardController::class, 'getHarvestHistory'])->name('dashboard.harvest-history');
    Route::get('/dashboard/ml-prediction/{toolNumber}', [DashboardController::class, 'getMLPrediction'])->name('dashboard.ml-prediction');
    
    // Export Data CSV
    Route::get('/export-data', [ExportController::class, 'export'])->name('export.data');
    
    // Manajemen Tanam
    Route::resource('plant-batches', PlantBatchController::class);

    // B. KOMUNITAS (Chat Sesama Petani)
    Route::get('/community-chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/community-chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/community-chat/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::delete('/community-chat/delete/{id}', [ChatController::class, 'destroy'])->name('chat.delete');

    // C. HELP CENTER (Chat Privat ke Admin)
    Route::get('/help-center', [HelpController::class, 'index'])->name('help.index');
    Route::post('/help-center/send', [HelpController::class, 'store'])->name('help.store');
    Route::get('/help-center/messages', [HelpController::class, 'getMessages'])->name('help.messages');
    // RUTE BARU: DETAIL ALAT
    Route::get('/devices/{tool}/detail', [DashboardController::class, 'showDeviceDetail'])->name('devices.detail');
    Route::get('/devices/{tool}/detail-data', [DashboardController::class, 'getDeviceDetailData'])->name('devices.detail-data');
    // RUTE BARU: DETAIL ALAT
    // URL: /devices/1/detail

    // RIWAYAT DATA SENSOR
    Route::get('/sensor-history', [SensorHistoryController::class, 'index'])->name('sensor-history.index');
    Route::get('/sensor-history/export', [SensorHistoryController::class, 'export'])->name('sensor-history.export');
    
    // TRIGGER PARAMETER
    Route::get('/parameter-trigger', [ParameterTriggerController::class, 'index'])->name('parameter-trigger.index');
    Route::post('/parameter-trigger', [ParameterTriggerController::class, 'store'])->name('parameter-trigger.store');
    Route::delete('/parameter-trigger/{id}', [ParameterTriggerController::class, 'destroy'])->name('parameter-trigger.destroy');

    // ====================================================
    // FITUR USER BIASA (Pembelian)
    // ====================================================
    Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('/pembelian/checkout', [PembelianController::class, 'checkout'])->name('pembelian.checkout');
    Route::post('/pembelian/aktivasi', [PembelianController::class, 'aktivasi'])->name('pembelian.aktivasi');
});

// 4. WILAYAH KHUSUS ADMIN
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard & Statistik
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [AdminDashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/sales/export', [AdminDashboardController::class, 'exportSales'])->name('sales.export');
    
    // Notifikasi Lonceng Admin
    Route::get('/notifications', [AdminDashboardController::class, 'getNotifications'])->name('notifications');

    // Manajemen User
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');

    // Inbox Support (Chat Admin dengan Petani)
    Route::get('/inbox', [AdminInboxController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/list', [AdminInboxController::class, 'getUsersList'])->name('inbox.list'); // API List User
    Route::get('/inbox/{user}', [AdminInboxController::class, 'show'])->name('inbox.show'); // Room Chat
    Route::get('/inbox/{user}/messages', [AdminInboxController::class, 'getMessages'])->name('inbox.messages'); // API Pesan
    Route::post('/inbox/{user}/reply', [AdminInboxController::class, 'reply'])->name('inbox.reply'); // Kirim Balasan
    Route::delete('/inbox/{user}/delete', [AdminInboxController::class, 'deleteConversation'])->name('inbox.delete_conversation');
    Route::put('/plant-batches/{plantBatch}', [PlantBatchController::class, 'update'])->name('plant-batches.update');
});

require __DIR__.'/auth.php';