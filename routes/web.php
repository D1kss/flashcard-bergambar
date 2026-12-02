<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\PublicFlashcardController;
use App\Http\Controllers\QrController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('Flashcard Bergambar is running', 200);
});

// Publik: dibuka dari QR Code, tanpa login.
Route::get('/flashcard/{flashcard}', [PublicFlashcardController::class, 'show'])->name('flashcard.show');
Route::get('/media/{flashcard}/image', [PublicFlashcardController::class, 'image'])->name('media.image');
Route::get('/media/{flashcard}/audio', [PublicFlashcardController::class, 'audio'])->name('media.audio');

Route::get('/admin/login', [AuthController::class, 'show'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

// Khusus admin.
Route::middleware(AdminAuth::class)->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [FlashcardController::class, 'index'])->name('dashboard');
    Route::get('/flashcards/create', [FlashcardController::class, 'create'])->name('create');
    Route::post('/flashcards', [FlashcardController::class, 'store'])->name('store');
    Route::get('/flashcards/{flashcard}/edit', [FlashcardController::class, 'edit'])->name('edit');
    Route::put('/flashcards/{flashcard}', [FlashcardController::class, 'update'])->name('update');
    Route::delete('/flashcards/{flashcard}', [FlashcardController::class, 'destroy'])->name('destroy');
    Route::post('/flashcards/{flashcard}/audio', [FlashcardController::class, 'saveAudio'])->name('audio');
    Route::get('/flashcards/{flashcard}/preview', [FlashcardController::class, 'preview'])->name('preview');

    Route::get('/flashcards/{flashcard}/qr', [QrController::class, 'show'])->name('qr');
    Route::get('/flashcards/{flashcard}/qr.{format}', [QrController::class, 'image'])
        ->whereIn('format', ['png', 'svg'])->name('qr.image');
});
