<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-simple', function () {
    return 'CA MARCHE !';
});

Route::get('/', function () {
    return view('welcome');
});
