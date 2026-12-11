
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\PokemonController;

Route::view('/', 'home')->name('home');

Route::get('/pokedex', [PokemonController::class, 'index'])
    ->name('pokemon.index');

Route::get('/pokemon/{pokemon:slug}', [PokemonController::class, 'show'])
    ->name('pokemon.show');
Route::get('/tipos', [TypeController::class, 'index'])
    ->name('types.index');
    Route::get('/tipos/{type:slug}', [TypeController::class, 'show'])
    ->name('types.show');
