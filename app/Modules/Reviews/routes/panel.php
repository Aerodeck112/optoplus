<?php

use App\Modules\Reviews\Http\Controllers\ReviewAdminController;
use Illuminate\Support\Facades\Route;

// 1.0.28: cod QR și fișă de tipărit pentru recenzii; cererea de recenzie pe email
Route::middleware('permission:orders.view')->group(function () {
    Route::get('recenzii/qr/comanda/{uuid}', [\App\Modules\Reviews\Http\Controllers\ReviewInviteController::class, 'orderQr'])->whereUuid('uuid')->name('reviews.qr.order');
    Route::get('recenzii/fisa/comanda/{uuid}', [\App\Modules\Reviews\Http\Controllers\ReviewInviteController::class, 'orderCard'])->whereUuid('uuid')->name('reviews.card.order');
});
Route::post('recenzii/invitatie/{uuid}', [\App\Modules\Reviews\Http\Controllers\ReviewInviteController::class, 'send'])->whereUuid('uuid')->middleware(['permission:orders.manage', 'throttle:20,1'])->name('reviews.invite.send');
Route::middleware('permission:cms.submissions')->group(function () {
    Route::get('recenzii/qr/general', [\App\Modules\Reviews\Http\Controllers\ReviewInviteController::class, 'generalQr'])->name('reviews.qr.general');
    Route::get('recenzii/fisa/general', [\App\Modules\Reviews\Http\Controllers\ReviewInviteController::class, 'generalCard'])->name('reviews.card.general');
    Route::get('recenzii', [ReviewAdminController::class, 'index'])->name('reviews.index');
    Route::post('recenzii/{id}', [ReviewAdminController::class, 'update'])->whereNumber('id')->name('reviews.update');
    Route::post('recenzii/{id}/sterge', [ReviewAdminController::class, 'destroy'])->whereNumber('id')->name('reviews.destroy');
});
