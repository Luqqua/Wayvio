<?php

use Illuminate\Support\Facades\Route;
use Modules\Partners\Http\Controllers\ReferralController;

Route::middleware('web')->group(function () {
    Route::get('/ref/{code}', [ReferralController::class, 'capture'])
        ->where('code', '[A-Za-z0-9_-]+')
        ->name('partner.referral.capture');
});
