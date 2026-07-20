<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/courses', function () {
    return view('courses');
})->name('courses');

Route::get('/department', function () {
    return view('departments');
})->name('department');

Route::get('/faculty', function () {
    return view('faculty');
})->name('faculty');