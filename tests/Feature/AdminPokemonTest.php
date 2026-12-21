<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\Pokemon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPokemonTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_pokemon_and_changes_are_logged(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 1,
            'name' => 'Bulbasaur',
            'slug' => 'bulbasaur',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pokemon.update', $pokemon), [
                'name' => 'Bulbasaur Test',
                'slug' => 'bulbasaur-test',
                'generation_id' => null,
                'species_id' => null,
                'form_name' => 'Prueba',
            ])
            ->assertRedirect(route('admin.pokemon.index'));

        $this->assertDatabaseHas('pokemon', [
            'id' => $pokemon->id,
            'name' => 'Bulbasaur Test',
            'slug' => 'bulbasaur-test',
            'form_name' => 'Prueba',
        ]);

        $log = AdminActivityLog::where('action', 'pokemon.updated')
            ->where('subject_id', $pokemon->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertSame('Bulbasaur', $log->old_values['name']);
        $this->assertSame('Bulbasaur Test', $log->new_values['name']);
    }

    public function test_normal_user_cannot_edit_pokemon(): void
    {
        $user = User::factory()->create();
        $user->role = 'user';
        $user->save();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 1,
            'name' => 'Bulbasaur',
            'slug' => 'bulbasaur',
        ]);

        $this->actingAs($user)
            ->patch(route('admin.pokemon.update', $pokemon), [
                'name' => 'Bulbasaur Test',
                'slug' => 'bulbasaur-test',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pokemon', [
            'id' => $pokemon->id,
            'name' => 'Bulbasaur',
        ]);
    }

    public function test_pokeapi_id_cannot_be_modified_through_admin_form(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 1,
            'name' => 'Bulbasaur',
            'slug' => 'bulbasaur',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pokemon.update', $pokemon), [
                'pokeapi_id' => 99999,
                'name' => 'Bulbasaur Test',
                'slug' => 'bulbasaur-test',
            ])
            ->assertRedirect(route('admin.pokemon.index'));

        $this->assertDatabaseHas('pokemon', [
            'id' => $pokemon->id,
            'pokeapi_id' => 1,
            'name' => 'Bulbasaur Test',
        ]);
    }
}
