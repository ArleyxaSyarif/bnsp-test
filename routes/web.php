<?php

use App\Http\Controllers\BusClassController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('bus', controller: BusClassController::class)->parameters(['bus' => 'busClass']);

Route::resource('pemesanan', controller: PemesananController::class);