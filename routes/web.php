<?php

use App\Http\Controllers\BrochureController;
use Illuminate\Support\Facades\Route;

// Public interactive Zxhi Bakes digital brochure (no admin required)
Route::get('/', [BrochureController::class, 'show'])->name('brochure.cover');

Route::get('/{page}', [BrochureController::class, 'show'])
    ->where('page', 'hub|pricelist|notes|family|address')
    ->name('brochure.section');

// Dynamic JSON endpoints for live brochure interactions
Route::get('/brochure/data', [BrochureController::class, 'data'])->name('brochure.data');
Route::post('/brochure/reviews', [BrochureController::class, 'storeReview'])->name('brochure.reviews.store');
Route::post('/brochure/inquiries', [BrochureController::class, 'storeInquiry'])->name('brochure.inquiries.store');
