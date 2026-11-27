<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ShoppingItemController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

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

// Rechtliches
Route::get('impressum', [LegalController::class, 'imprint'])->name('legal.imprint');
Route::get('datenschutz', [LegalController::class, 'privacy'])->name('legal.privacy');
