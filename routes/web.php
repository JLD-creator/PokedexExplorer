
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PokemonController as AdminPokemonController;
use App\Http\Controllers\Admin\CollectionController as AdminCollectionController;
use App\Http\Controllers\PokemonCompareController;
use App\Http\Controllers\PokemonCaptureController;
use App\Http\Controllers\BattleSimulatorController;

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
Route::get('/comparador', [PokemonCompareController::class, 'index'])
    ->name('pokemon.compare');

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
// Pokédex personal
    Route::get('/mi-pokedex', [PokemonCaptureController::class, 'index'])
        ->name('captures.index');

    Route::post('/pokemon/{pokemon:slug}/captura', [PokemonCaptureController::class, 'store'])
        ->name('captures.store');

    Route::delete('/pokemon/{pokemon:slug}/captura', [PokemonCaptureController::class, 'destroy'])
        ->name('captures.destroy');
            // Simulador de combates
    Route::get('/simulador-combate', [BattleSimulatorController::class, 'index'])
        ->name('battle.index');

    Route::post('/simulador-combate/turno', [BattleSimulatorController::class, 'playTurn'])
        ->name('battle.turn');
});
    
// Consulta de colecciones públicas y propias
Route::get('/colecciones/{collection}', [CollectionController::class, 'show'])
    ->name('collections.show');
// Panel de administración
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
            Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
    ->name('users.update-role');

Route::get('/pokemon', [AdminPokemonController::class, 'index'])
    ->name('pokemon.index');

Route::get('/pokemon/{pokemon}/edit', [AdminPokemonController::class, 'edit'])
    ->name('pokemon.edit');

Route::patch('/pokemon/{pokemon}', [AdminPokemonController::class, 'update'])
    ->name('pokemon.update');
    Route::get('/collections', [AdminCollectionController::class, 'index'])
    ->name('collections.index');

Route::patch('/collections/{collection}/hide', [AdminCollectionController::class, 'hide'])
    ->name('collections.hide');

Route::patch('/collections/{collection}/restore', [AdminCollectionController::class, 'restore'])
    ->name('collections.restore');
    Route::get('/activity-logs', [
    \App\Http\Controllers\Admin\AdminActivityLogController::class,
    'index'
])->name('activity-logs.index');
    });
