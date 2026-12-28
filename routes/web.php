<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::view('posts', 'posts')->name('posts');
});

Route::middleware(['auth'])->group(function () {
    Route::view('chat', 'chat')->name('chat');
});

require __DIR__.'/settings.php';
