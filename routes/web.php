<?php

use Illuminate\Support\Facades\Route;

// SPA entry (Vue + Vite)
Route::view('/login', 'spa')->name('login');
Route::view('/', 'spa')->name('app');



