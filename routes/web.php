<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Living style guide for the design tokens and components. Not available in production.
if (! app()->isProduction()) {
    Route::view('design-system', 'design-system')->name('design-system');
}

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
