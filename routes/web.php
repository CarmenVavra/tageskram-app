<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ShoppingItemController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Anmeldung und Passwort vergessen (nur für Gäste)
Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');

    Route::get('registrieren', [RegisterController::class, 'create'])->name('register');
    Route::post('registrieren', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

    Route::get('passwort-vergessen', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('passwort-vergessen', [ForgotPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.email');

    Route::get('passwort-zuruecksetzen/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('passwort-zuruecksetzen', [ResetPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // Konto
    Route::get('konto', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('konto/passwort', [AccountController::class, 'updatePassword'])->name('account.password');

    // Todos
    Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::resource('todos', TodoController::class)->only(['index', 'store', 'update', 'destroy']);

    // Einkaufsliste
    Route::post('shopping/book', [ShoppingItemController::class, 'book'])->name('shopping.book');
    Route::patch('shopping/{item}/toggle', [ShoppingItemController::class, 'toggle'])->name('shopping.toggle');
    Route::resource('shopping', ShoppingItemController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['shopping' => 'item']);

    // Geschäfte
    Route::resource('stores', StoreController::class)->only(['index', 'store', 'update', 'destroy']);

    // Finanzen
    Route::resource('finances', TransactionController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['finances' => 'transaction']);
});

// Rechtliches (öffentlich)
Route::get('impressum', [LegalController::class, 'imprint'])->name('legal.imprint');
Route::get('datenschutz', [LegalController::class, 'privacy'])->name('legal.privacy');
