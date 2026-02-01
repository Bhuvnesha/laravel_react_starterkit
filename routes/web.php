<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::get('/test', function () {
    return Inertia::render('components/test');
})->name('test');

Route::resource('tasks', App\Http\Controllers\TaskController::class);
