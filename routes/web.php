<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'ultrastream.index')->name('inicio');
Route::view('/login', 'ultrastream.login')->name('login');
Route::view('/admin', 'ultrastream.admin')->name('admin');
