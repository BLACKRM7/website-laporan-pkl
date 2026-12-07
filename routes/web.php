<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
})->name('beranda');

Route::view('/project-manager', 'pages.pm')->name('pm');
Route::view('/ui-ux-designer', 'pages.uiux')->name('uiux');
Route::view('/digital-marketing', 'pages.digmar')->name('digmar');
Route::view('/back-end-developer', 'pages.backend')->name('backend');
Route::view('/profil-dudi', 'pages.profil')->name('profil');
