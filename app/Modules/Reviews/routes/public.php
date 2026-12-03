<?php

use App\Modules\Reviews\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// 1.0.27: recenzii fără cont (pe produse și despre magazin); se publică după moderare
// 1.0.28: pagina generală și pagina de invitație după comandă (cod QR / email)
Route::get('recenzie', [ReviewController::class, 'general'])->name('reviews.general');
Route::get('recenzie/{token}', [ReviewController::class, 'invite'])->where('token', '[A-Za-z0-9]{32}')->middleware('throttle:30,1')->name('reviews.invite');
Route::post('recenzii', [ReviewController::class, 'store'])->middleware('throttle:5,10,recenzii')->name('reviews.store');
