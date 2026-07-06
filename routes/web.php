<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/portfolio-demo', function () {
    return view('portfolio.demo');
});

Route::get('/portfolio-olive', function () {
    return view('portfolio.olive');
});

Route::get('/undangan-nikah', function () {
    return view('undangan-nikah.index');
});
