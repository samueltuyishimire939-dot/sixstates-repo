<?php

use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Front.pages.Home.index');
});

Route::get('/About', function () {
    return view('Front.pages.About.index');
})->name('About');

Route::get('/Services', function () {
    return view('Front.pages.Services.index');
})->name('services');

Route::get('/Servicearea', function () {
    return view('Front.pages.serviceArea.index');
})->name('servicearea');

Route::get('/contacty', function () {
    return view('Front.pages.contact.index');
})->name('contacty');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
