
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_pokemon', function (Blueprint $table) {
            $table->id();

            $table->foreignId('team_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('pokemon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('position');

            $table->timestamps();

            // Un Pokémon no puede repetirse en el mismo equipo.
            $table->unique(['team_id', 'pokemon_id']);

            // No puede haber dos Pokémon en la misma posición.
            $table->unique(['team_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_pokemon');
    }
};
