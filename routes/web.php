<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/showformtinhtuoi', 'App\Http\Controllers\AgeController@showformtinhtuoi');

Route::post('/tinhtuoi', 'App\Http\Controllers\AgeController@tinhtuoi');

use App\Http\Controllers\BookController;

Route::get('/tac-pham-kinh-dien', 'App\Http\Controllers\BookController@tacphamkinhdien');

Route::get('/them-the-loai', action: 'App\Http\Controllers\BookController@themtheloai');

Route::get('/sua-the-loai', action: 'App\Http\Controllers\BookController@suatheloai');

Route::get('/xoa-the-loai', action: 'App\Http\Controllers\BookController@xoatheloai');