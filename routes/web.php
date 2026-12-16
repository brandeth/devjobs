<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('jobs/{job}', [JobController::class, 'show'])->whereNumber('job')->name('jobs.show');

// Living style guide for the design tokens and components. Not available in production.
if (! app()->isProduction()) {
    Route::view('design-system', 'design-system')->name('design-system');
}

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
