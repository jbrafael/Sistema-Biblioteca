<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas geradas pelo Laravel UI (Login, Register, etc)
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Grupo de rotas protegidas por login
Route::middleware('auth')->group(function () {
    
    // CRUDs Básicos
    Route::resource('categories', CategoryController::class);
    Route::resource('authors', AuthorController::class);
    Route::resource('publishers', PublisherController::class);
    Route::resource('users', UserController::class)->except(['create', 'store', 'destroy']);
    Route::patch('/users/{user}/clear-debit', [UserController::class, 'clearDebit'])->name('users.clearDebit');

    // --- ROTAS DA ENTIDADE BOOK ---
    // Criação manual (Inputs de ID)
    Route::get('/books/create-id-number', [BookController::class, 'createWithId'])->name('books.create.id');
    Route::post('/books/create-id-number', [BookController::class, 'storeWithId'])->name('books.store.id');
    
    // --- ROTAS DE EMPRÉSTIMOS ---
    Route::post('/books/{book}/borrow', [BorrowingController::class, 'store'])->name('books.borrow');
    Route::get('/users/{user}/borrowings', [BorrowingController::class, 'userBorrowings'])->name('users.borrowings');
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');

    // Criação com Selects
    Route::get('/books/create-select', [BookController::class, 'createWithSelect'])->name('books.create.select');
    Route::post('/books/create-select', [BookController::class, 'storeWithSelect'])->name('books.store.select');
    
    // O resource gera o books.index, books.show, books.edit, books.update e books.destroy
    Route::resource('books', BookController::class)->except(['create', 'store']);
});