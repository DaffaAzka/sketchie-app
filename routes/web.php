<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Volt::get('sketch/{username}', function (string $username) {
//     return view('sketch', compact('username'));
// })->middleware(['auth', 'verified'])->name('sketch');

Route::view('inbox', 'inbox')
    ->middleware(['auth'])
    ->name('inbox');

Volt::route('sketch/{username}', 'doodle.form')
    // ->middleware(['guest'])
    ->name('sketch');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
