<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\EmailPreviewController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::get('jobs/{job}', [JobController::class, 'show'])->whereNumber('job')->name('jobs.show');

// Living style guide for the design tokens and components, with previews of the error
// pages and account emails. Not available in production.
if (! app()->isProduction()) {
    Route::view('design-system', 'design-system')->name('design-system');
    Route::get('design-system/errors/{code}', fn (int $code) => abort($code))
        ->whereIn('code', ['401', '403', '404', '419', '429', '500', '503'])
        ->name('design-system.error');
    Route::get('design-system/emails/{email}', EmailPreviewController::class)
        ->whereIn('email', EmailPreviewController::EMAILS)
        ->name('design-system.email');
}

// "Try the demo": a throwaway employer account (config/demo.php).
Route::post('demo', [DemoController::class, 'store'])->middleware(['guest', 'throttle:demo'])->name('demo.store');

// Employer dashboard: the user's company and the jobs it posts.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard.jobs')->name('dashboard');
    Route::livewire('dashboard/company', 'pages::dashboard.company')->name('dashboard.company');
    Route::livewire('dashboard/jobs/create', 'pages::dashboard.job-form')->name('dashboard.jobs.create');
    Route::livewire('dashboard/jobs/{job}/edit', 'pages::dashboard.job-form')->whereNumber('job')->name('dashboard.jobs.edit');
});

require __DIR__.'/settings.php';
