<?php

use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Mahasiswa\ItemController as MahasiswaItemController;
use App\Http\Controllers\Mahasiswa\LoanController as MahasiswaLoanController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('items', [AdminItemController::class, 'index'])->name('items.index');
        Route::get('items/create', [AdminItemController::class, 'create'])->name('items.create');
        Route::post('items', [AdminItemController::class, 'store'])->name('items.store');
        Route::get('items/{item}/edit', [AdminItemController::class, 'edit'])->name('items.edit');
        Route::put('items/{item}', [AdminItemController::class, 'update'])->name('items.update');
        Route::delete('items/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');

        Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::post('loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
        Route::post('loans/{loan}/return', [AdminLoanController::class, 'returnLoan'])->name('loans.return');
    });

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('items', [MahasiswaItemController::class, 'index'])->name('items.index');
        Route::get('loans', [MahasiswaLoanController::class, 'index'])->name('loans.index');
        Route::post('loans', [MahasiswaLoanController::class, 'store'])->name('loans.store');
        Route::delete('loans/{loan}', [MahasiswaLoanController::class, 'destroy'])->name('loans.destroy');
    });
});

require __DIR__.'/settings.php';
use App\Http\Controllers\AlatController;
Route::resource('alat', AlatController::class);
