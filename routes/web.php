<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Clubs\Index;
use App\Livewire\Clubs\Create;
use App\Livewire\Clubs\Edit;
use App\Livewire\Clubs\Show;
use App\Livewire\Clubs\CreateAdmin;
use App\Livewire\Clubs\EditAdmin;
use App\Livewire\Admin\CreateUser;
use App\Livewire\Admin\Dashboard as AdminDashboard;


Route::view('/', 'welcome');

Route::get('/dashboard', function () {

    if (auth()->user()->isSuperAdmin()) {
        return redirect()->route('clubs.index');
    }

    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');

})->middleware(['auth','verified',])->name('dashboard');




Route::middleware(['auth','verified','role:Administrador',
    ])->group(function () {

        Route::get('/admin/dashboard',AdminDashboard::class
        )->name('admin.dashboard');

         Route::get('/admin/clubs/{club}/users/create', CreateUser::class)
        ->name('admin.clubs.users.create');

    });


/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'role:Super Admin',
])->group(function () {

    Route::get('/clubs', Index::class)
        ->name('clubs.index');

    Route::get('/clubs/create', Create::class)
        ->name('clubs.create');

    Route::get('/clubs/{club}', Show::class)
        ->name('clubs.show');

    Route::get('/clubs/{club}/edit', Edit::class)
        ->name('clubs.edit');

    Route::get(
        '/clubs/{club}/admin/create',
        CreateAdmin::class
    )->name('clubs.admin.create');

    Route::get(
    '/clubs/{user}/admin/edit',
    EditAdmin::class
    )->name('admin.edit');
});


/*
|--------------------------------------------------------------------------
| PERFIL
|--------------------------------------------------------------------------
*/

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
