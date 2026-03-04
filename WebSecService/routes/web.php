<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});
Route::get('/b', function () {
    return view('b');
});
Route::get('/ex1', function () {
    return view('ex1');
});
Route::get('/ex2', function () {
    return view('ex2');
});
