<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Guest\WelcomeComponent;
use App\Livewire\Guest\AboutComponent;

Route::get('/', WelcomeComponent::class)->name('home');
Route::get('/about', AboutComponent::class)->name('about');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
