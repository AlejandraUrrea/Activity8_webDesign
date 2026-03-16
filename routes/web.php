<?php

use App\Http\Controllers\SuperheroController;
use Illuminate\Support\Facades\Route;

Route::resource('superheroes', SuperheroController::class);

Route::get('/', function () {
    return view('welcome');
});
