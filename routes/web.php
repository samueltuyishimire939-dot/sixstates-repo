<?php

use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Services\ServicesController;

Route::get('/', function () {
    return view('Front.pages.Home.index');
});

Route::get('/About', function () {
    return view('Front.pages.About.index');
})->name('About');

Route::get('/services/cargo', function () {
    return view('Front.pages.Services.cargo');
})->name('services.cargo');


Route::get('/contacty', function () {
    return view('front.pages.contact.index');
})->name('contact');

Route::get('/request', function () {
    return view('front.pages.request.index');
})->name('request');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

     // READ (show all services)
    Route::get('/services', [ServicesController::class, 'index'])->name('services.index');

    // CREATE FORM
    Route::get('/services/create', [ServicesController::class, 'create'])->name('services.create');

    // STORE DATA
    Route::post('/services/store', [ServicesController::class, 'store'])->name('services.store');

    // EDIT FORM
    Route::get('/services/edit/{id}', [ServicesController::class, 'edit'])->name('services.edit');

    // UPDATE DATA
    Route::post('/services/update/{id}', [ServicesController::class, 'update'])->name('services.update');

    // DELETE DATA
    Route::delete('/services/delete/{id}', [ServicesController::class, 'destroy'])->name('services.destroy');
});
