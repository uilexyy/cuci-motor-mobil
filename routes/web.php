<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Models\Order;

Route::get('/', function () {
    $orders = Order::with(['customer', 'service'])->latest()->get();
    $totalAntrian = $orders->count();
    $menunggu = $orders->where('status', 'menunggu')->count();
    $proses = $orders->where('status', 'proses')->count();
    $selesai = $orders->where('status', 'selesai')->count();
    $totalPendapatan = $orders->where('status', 'selesai')->sum('total_price');

    return view('dashboard', compact('totalAntrian', 'menunggu', 'proses', 'selesai', 'totalPendapatan'));
})->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('authenticate');
    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('register', [AuthController::class, 'store'])->name('register.store');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{order}/struk', [OrderController::class, 'receipt'])->name('orders.receipt');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('services', ServiceController::class);
});
