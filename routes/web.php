<?php

use Illuminate\Support\Facades\Route;
use App\Models\Universe;
use App\Models\Character;
use App\Models\Superpower;

Route::get('/', function () {
    return view('welcome');
});

// 1. Universes Route
Route::get('/universes', function () {
    // Fetch all records from the 'universes' table
    $universes = Universe::all();
    return view('universes', ['universes' => $universes]);
});

// 2. Superheroes Route
Route::get('/superheroes', function () {
    // Fetch all records from the 'characters' table
    $superheroes = Character::all();
    return view('superheroes', ['superheroes' => $superheroes]);
});

// 3. Superpowers Route
Route::get('/superpowers', function () {
    // Fetch all records from the 'superpowers' table
    $superpowers = Superpower::all();
    return view('superpowers', ['superpowers' => $superpowers]);
});