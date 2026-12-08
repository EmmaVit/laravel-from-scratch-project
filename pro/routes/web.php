<?php

use Illuminate\Support\Facades\Route;

Route::get('home', function (){
    return view('home');
});

Route::get('welcome', function(){
    return view('welcome');
});

Route::get('about', function(){
    return view('about');
});

