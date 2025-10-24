<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ContributionsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessageSend;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('members', MemberController::class)->middleware('role:leader,top-leader,admin');
    Route::get('/contributions', [ContributionsController::class, 'index'])->middleware('role:user,leader,top-leader,admin')->name('contributions.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->middleware('role:user,leader,top-leader,admin')->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->middleware('role:user,leader,top-leader,admin')->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->middleware('role:user,leader,top-leader,admin')->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->middleware('role:user,leader,top-leader,admin')->name('transactions.show');
    Route::post('/transactions/{transaction}/reverse', [TransactionController::class, 'reverse'])->middleware('role:leader,top-leader,admin')->name('transactions.reverse');
    Route::get('/reports', [ReportsController::class, 'index'])->middleware('role:top-leader,admin')->name('reports.index');
    Route::get('/reports/export', [ReportsController::class, 'exportPdf'])->middleware('role:top-leader,admin')->name('reports.export');

    Route::resource('users', UserController::class)->only(['index'])->middleware('role:admin');
    Route::post('users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole')->middleware('role:admin');

    Route::get('/messages/send', [MessageSend::class, 'index'])->middleware('role:admin,leader,top-leader')->name('messages.index');
    Route::post('/messages/send', [MessageSend::class, 'store'])->middleware('role:admin,leader,top-leader')->name('messages.store');
    Route::post('/messages/bulk-send', [MessageSend::class, 'bulkStore'])->middleware('role:admin,leader,top-leader')->name('messages.bulkStore');
    Route::get('/messages/member/{userId}', [MessageSend::class, 'memberMessages'])->middleware('role:admin,leader,top-leader')->name('messages.member');

    Route::get('/loans', [LoanController::class, 'index'])->middleware('role:user,leader,top-leader,admin')->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->middleware('role:user,leader,top-leader,admin')->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->middleware('role:user,leader,top-leader,admin')->name('loans.store');
    Route::get('/loans/pending', [LoanController::class, 'pending'])->middleware('role:leader,top-leader,admin')->name('loans.pending');
    Route::patch('/loans/{loan}/confirm', [LoanController::class, 'confirm'])->middleware('role:leader,top-leader,admin')->name('loans.confirm');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
