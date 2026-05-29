<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Clubs\Index;
use App\Livewire\Clubs\Create;
use App\Livewire\Clubs\Edit;
use App\Livewire\Clubs\Show;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/clubs', Index::class)
    ->name('clubs.index');

Route::get('/clubs/create', Create::class)
    ->name('clubs.create');

Route::get('/clubs/{club}/edit', Edit::class)
    ->name('clubs.edit');

Route::get('/clubs/{club}', Show::class)
    ->name('clubs.show');
require __DIR__.'/auth.php';
