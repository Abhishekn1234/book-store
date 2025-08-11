<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;

Route::get('/', [MainController::class, 'listBooks'])->name('books.index');
Route::get('/books', [MainController::class, 'listBooks'])->name('books.list');
Route::get('/book/{id}', [MainController::class, 'bookDetails'])->name('books.details');
use App\Http\Controllers\WeatherController;

Route::get('/weather', [WeatherController::class, 'index'])->name('weather');
Route::match(['get', 'post'], '/books/search', [BookController::class, 'search'])->name('books.search');

Auth::routes();
Route::get('/google-books', [MainController::class, 'fetchGoogleBooks']);

 Route::get('/admin/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');

Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('admin.edit');
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

Route::middleware(['auth'])->group(function () {
   
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');

    Route::middleware('can:isAdmin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        
    });
});
