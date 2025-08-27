<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ContributionsController;
use App\Http\Controllers\TransactionController; // Added missing import
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

Route::get('/index', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('index'); // Uncommented middleware

Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members', [MemberController::class, 'store'])->name('members.store');
Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
Route::get('/members', [MemberController::class, 'index'])->name('members.index'); // Removed duplicate definition

Route::middleware(['auth'])->group(function () {
    Route::resource('transactions', TransactionController::class);
    Route::post('transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/contributions', [ContributionsController::class, 'index'])->name('contributions.index');
Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/reports/export-pdf', [ReportsController::class, 'exportPdf'])->name('reports.exportPdf');

Route::get('/check-assets', function () {
    return response()->json([
        'jquery_loaded' => file_get_contents('https://code.jquery.com/jquery-3.7.1.min.js') !== false,
        'bootstrap_js_loaded' => file_get_contents('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js') !== false,
        'font_awesome_loaded' => file_get_contents('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css') !== false
    ]);
}); // Removed error suppression (@) in file_get_contents

require __DIR__.'/auth.php';
