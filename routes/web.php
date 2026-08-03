<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/profil', function () {
    return view('pages/profil');
});

Route::get('/kontak', function () {
    return view('pages/kontak');
});

Route::get('/tentang', function () {
    return view('pages/tentang');
});