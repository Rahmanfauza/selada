<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/klasifikasi', function () {
    return view('klasifikasi');
});
