<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/clases', 'pages.classes')->name('classes');
Route::view('/horario', 'pages.schedule')->name('schedule');
Route::view('/tarifas', 'pages.pricing')->name('pricing');
Route::view('/instalaciones', 'pages.facilities')->name('facilities');
Route::view('/equipo', 'pages.team')->name('team');
Route::view('/nosotros', 'pages.about')->name('about');
Route::view('/contacto', 'pages.contact')->name('contact');
Route::view('/prueba-gratis', 'pages.trial')->name('trial');
Route::view('/faq', 'pages.faq')->name('faq');
