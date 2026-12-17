
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\TeamController;


Route::view('/', 'home')->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();

    $stats = [
        'favorites' => $user->favorites()->count(),
        'collections' => $user->collections()->count(),
        'teams' => $user->teams()->count(),
    ];

    return view('dashboard', compact('stats'));
})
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
            // Gestión de equipos Pokémon
    Route::get('/equipos', [TeamController::class, 'index'])
        ->name('teams.index');

    Route::get('/equipos/crear', [TeamController::class, 'create'])
        ->name('teams.create');

    Route::post('/equipos', [TeamController::class, 'store'])
        ->name('teams.store');

    Route::get('/equipos/{team}/editar', [TeamController::class, 'edit'])
        ->name('teams.edit');

    Route::put('/equipos/{team}', [TeamController::class, 'update'])
        ->name('teams.update');

    Route::delete('/equipos/{team}', [TeamController::class, 'destroy'])
        ->name('teams.destroy');

    Route::get('/equipos/{team}', [TeamController::class, 'show'])
        ->name('teams.show');

    Route::post('/equipos/{team}/pokemon', [TeamController::class, 'addPokemon'])
        ->name('teams.pokemon.add');

    Route::delete('/equipos/{team}/pokemon/{pokemon}', [TeamController::class, 'removePokemon'])
        ->name('teams.pokemon.remove');

});
// Consulta de colecciones públicas y propias
Route::get('/colecciones/{collection}', [CollectionController::class, 'show'])
    ->name('collections.show');
