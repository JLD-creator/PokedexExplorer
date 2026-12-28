<?php

namespace Tests\Feature;

use App\Models\Pokemon;
use App\Models\PokemonCapture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PokemonCaptureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_a_captured_pokemon(): void
    {
        $user = User::factory()->create();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 1,
            'name' => 'Bulbasaur',
            'slug' => 'bulbasaur',
        ]);

        $this->actingAs($user)
            ->post(route('captures.store', $pokemon), [
                'captured_at' => '2026-12-28',
                'notes' => 'Mi primer Pokémon.',
            ])
            ->assertRedirect();

        $capture = PokemonCapture::where('user_id', $user->id)
            ->where('pokemon_id', $pokemon->id)
            ->first();

        $this->assertNotNull($capture);
        $this->assertSame('2026-12-28', $capture->captured_at->toDateString());
        $this->assertSame('Mi primer Pokémon.', $capture->notes);
    }

    public function test_registering_same_pokemon_updates_existing_capture(): void
    {
        $user = User::factory()->create();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 4,
            'name' => 'Charmander',
            'slug' => 'charmander',
        ]);

        PokemonCapture::create([
            'user_id' => $user->id,
            'pokemon_id' => $pokemon->id,
            'captured_at' => '2026-12-01',
            'notes' => 'Fecha inicial.',
        ]);

        $this->actingAs($user)
            ->post(route('captures.store', $pokemon), [
                'captured_at' => '2026-12-28',
                'notes' => 'Fecha actualizada.',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('pokemon_captures', 1);

        $capture = PokemonCapture::where('user_id', $user->id)
            ->where('pokemon_id', $pokemon->id)
            ->first();

        $this->assertNotNull($capture);
        $this->assertSame('2026-12-28', $capture->captured_at->toDateString());
        $this->assertSame('Fecha actualizada.', $capture->notes);
    }

    public function test_user_cannot_modify_another_users_capture(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 7,
            'name' => 'Squirtle',
            'slug' => 'squirtle',
        ]);

        PokemonCapture::create([
            'user_id' => $owner->id,
            'pokemon_id' => $pokemon->id,
            'captured_at' => '2026-12-01',
            'notes' => 'Captura original.',
        ]);

        $this->actingAs($anotherUser)
            ->post(route('captures.store', $pokemon), [
                'captured_at' => '2026-12-28',
                'notes' => 'Captura independiente.',
            ])
            ->assertRedirect();

        $ownerCapture = PokemonCapture::where('user_id', $owner->id)
            ->where('pokemon_id', $pokemon->id)
            ->first();

        $this->assertNotNull($ownerCapture);
        $this->assertSame('Captura original.', $ownerCapture->notes);
        $this->assertSame(
            '2026-12-01',
            $ownerCapture->captured_at->toDateString()
        );

        $this->assertDatabaseHas('pokemon_captures', [
            'user_id' => $anotherUser->id,
            'pokemon_id' => $pokemon->id,
            'notes' => 'Captura independiente.',
        ]);
    }

    public function test_user_cannot_delete_another_users_capture(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $pokemon = Pokemon::create([
            'pokeapi_id' => 25,
            'name' => 'Pikachu',
            'slug' => 'pikachu',
        ]);

        PokemonCapture::create([
            'user_id' => $owner->id,
            'pokemon_id' => $pokemon->id,
            'notes' => 'Captura del propietario.',
        ]);

        $this->actingAs($anotherUser)
            ->delete(route('captures.destroy', $pokemon))
            ->assertRedirect();

        $this->assertDatabaseHas('pokemon_captures', [
            'user_id' => $owner->id,
            'pokemon_id' => $pokemon->id,
            'notes' => 'Captura del propietario.',
        ]);
    }

    public function test_guest_cannot_access_personal_pokedex(): void
    {
        $this->get(route('captures.index'))
            ->assertRedirect(route('login'));
    }
}