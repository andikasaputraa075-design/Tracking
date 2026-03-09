<?php
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\UangMasukController;
use App\Http\Controllers\UangKeluarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Auth::routes();

// Export routes
Route::get('saldo/export-excel', [SaldoController::class, 'export_excel'])->name('saldo.export_excel');
Route::get('uangmasuk/export-excel', [UangMasukController::class, 'export_excel'])->name('uangmasuk.export_excel');
Route::get('uangkeluar/export-excel', [UangKeluarController::class, 'export_excel'])->name('uangkeluar.export_excel');

// Resource routes
Route::resource('saldo', SaldoController::class)->middleware('auth');
Route::resource('uangmasuk', UangMasukController::class)->middleware('auth');
Route::resource('uangkeluar', UangKeluarController::class)->middleware('auth');

// Admin
Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('admin-area', function () {
        $controller = new \App\Http\Controllers\AdminController();
        return $controller->index();
    })->name('admin.dashboard');
});

// Home
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');