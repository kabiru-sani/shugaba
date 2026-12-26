<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeoController;
use App\Livewire\Admin\CommandCenter;
use App\Livewire\Guest\WelcomeComponent;
use App\Livewire\Guest\AboutComponent;
use App\Livewire\Guest\InitiativesComponent;
use App\Livewire\Guest\BulletinComponent;
use App\Livewire\Guest\ContactComponent;

Route::get('/', WelcomeComponent::class)->name('home');
Route::get('/about', AboutComponent::class)->name('about');
Route::get('/initiatives', InitiativesComponent::class)->name('initiatives');
Route::get('/bulletin', BulletinComponent::class)->name('bulletin');
Route::get('/contact', ContactComponent::class)->name('contact');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', CommandCenter::class)->name('dashboard');
    Route::get('/admin', CommandCenter::class)->name('admin');
});
