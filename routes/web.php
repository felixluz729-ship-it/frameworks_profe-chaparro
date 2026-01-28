<?php

use Illuminate\Support\Facades\Route;

Route::view('/','index')->name('index');
Route::view('about','about')->name('about');
Route::view('services','services')->name('services');
Route::view('contact','contact')->name('contact');
//Route::get('mi/ruta/','ControladorDeLaRuta');
//Route::post();
//Route::put();
//Route::delete();
//Route::patch();



