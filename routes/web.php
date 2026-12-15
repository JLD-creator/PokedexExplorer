
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CollectionController;


Route::view('/', 'home')->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::get('/pokedex', [PokemonController::class, 'index'])
    ->name('pokemon.index');

Route::get('/pokemon/{pokemon:slug}', [PokemonController::class, 'show'])
    ->name('pokemon.show');

Route::get('/tipos', [TypeController::class, 'index'])
    ->name('types.index');

Route::get('/tipos/{type:slug}', [TypeController::class, 'show'])
    ->name('types.show');
Route::get('/colecciones-publicas', [CollectionController::class, 'publicIndex'])
    ->name('collections.public');

Route::middleware('auth')->group(function () {

    // Favoritos
    Route::get('/favoritos', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/pokemon/{pokemon:slug}/favorito', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::delete('/pokemon/{pokemon:slug}/favorito', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');

    // Gestión de colecciones
    Route::get('/colecciones', [CollectionController::class, 'index'])
        ->name('collections.index');

    Route::get('/colecciones/crear', [CollectionController::class, 'create'])
        ->name('collections.create');

    Route::post('/colecciones', [CollectionController::class, 'store'])
        ->name('collections.store');

    Route::get('/colecciones/{collection}/editar', [CollectionController::class, 'edit'])
        ->name('collections.edit');

    Route::put('/colecciones/{collection}', [CollectionController::class, 'update'])
        ->name('collections.update');

    Route::delete('/colecciones/{collection}', [CollectionController::class, 'destroy'])
        ->name('collections.destroy');

    Route::post('/colecciones/{collection}/pokemon', [CollectionController::class, 'addPokemon'])
        ->name('collections.pokemon.add');

    Route::delete('/colecciones/{collection}/pokemon/{pokemon}', [CollectionController::class, 'removePokemon'])
        ->name('collections.pokemon.remove');
    Route::view('/perfil', 'profile.edit')
        ->name('profile.edit');

});
// Consulta de colecciones públicas y propias
Route::get('/colecciones/{collection}', [CollectionController::class, 'show'])
    ->name('collections.show');
