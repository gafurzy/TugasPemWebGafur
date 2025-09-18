<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('tugas1.home');
})->name('home');
Route::get('/about', function () {
    return view('tugas1.about');
})->name('about');
Route::get('/productlist', function () {
    return view('tugas1.productlist');
})->name('productlist');
Route::get('/productsingle', function () {
    return view('tugas1.productsingle');
})->name('productsingle');
Route::get('/contact', function () {
    return view('tugas1.contact');
})->name('contact');


