<?php

use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\OwnerPinController;
use App\Http\Controllers\ProfileSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [ExperienceController::class, 'home'])->name('home');

Route::get('/owner', [ExperienceController::class, 'index'])->name('owner');

Route::post('/owner/pin/verify', [OwnerPinController::class, 'verify'])
    ->middleware('throttle:5,1')
    ->name('owner.pin.verify');

Route::post('/owner/pin/setup', [OwnerPinController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('owner.pin.setup');

Route::middleware('owner.pin')->group(function () {
    Route::put('/owner/profile-settings', [ProfileSettingController::class, 'update'])->name('owner.profile-settings.update');
    Route::post('/owner/education', [EducationController::class, 'store'])->name('owner.education.store');
    Route::put('/owner/education/{education}', [EducationController::class, 'update'])->name('owner.education.update');
    Route::delete('/owner/education/{education}', [EducationController::class, 'destroy'])->name('owner.education.destroy');
    Route::post('/store-owner', [ExperienceController::class, 'store'])->name('store-owner');
    Route::get('/experiences/{experience}/edit', [ExperienceController::class, 'edit'])->name('experiences.edit');
    Route::put('/experiences/{experience}', [ExperienceController::class, 'update'])->name('experiences.update');
    Route::delete('/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');
    Route::post('/owner/pin/change', [OwnerPinController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('owner.pin.update');
});