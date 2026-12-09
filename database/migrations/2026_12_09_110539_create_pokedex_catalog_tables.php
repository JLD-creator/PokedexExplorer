
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // GENERACIONES
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('pokeapi_id')->unique();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // TIPOS
        Schema::create('types', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('pokeapi_id')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // ESPECIES
        Schema::create('pokemon_species', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pokeapi_id')->unique();
            $table->string('name')->unique();

            $table->foreignId('generation_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('evolves_from_species_id')
                ->nullable()
                ->constrained('pokemon_species')
                ->nullOnDelete();

            $table->boolean('is_baby')->default(false);
            $table->boolean('is_legendary')->default(false);
            $table->boolean('is_mythical')->default(false);

            $table->jsonb('names')->nullable();
            $table->jsonb('flavor_text_entries')->nullable();

            $table->timestamps();

            $table->index('generation_id');
        });

        // POKÉMON Y FORMAS
        Schema::create('pokemon', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pokeapi_id')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();

            $table->foreignId('species_id')
                ->nullable()
                ->constrained('pokemon_species')
                ->nullOnDelete();

            $table->foreignId('generation_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('form_name')->nullable();
            $table->boolean('is_default')->default(true);

            $table->unsignedSmallInteger('height')->nullable();
            $table->unsignedSmallInteger('weight')->nullable();
            $table->unsignedSmallInteger('base_experience')->nullable();

            $table->unsignedInteger('pokemon_order')->nullable();

            $table->jsonb('sprites')->nullable();
            $table->jsonb('cries')->nullable();

            $table->timestamps();

            $table->index('species_id');
            $table->index('generation_id');
        });

        // ESTADÍSTICAS
        Schema::create('pokemon_stats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pokemon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('stat_name');
            $table->unsignedSmallInteger('base_stat');

            $table->timestamps();

            $table->unique(['pokemon_id', 'stat_name']);
        });

        // TIPOS DE CADA POKÉMON
        Schema::create('pokemon_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pokemon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedTinyInteger('slot');

            $table->unique(['pokemon_id', 'slot']);
            $table->unique(['pokemon_id', 'type_id']);
        });

        // HABILIDADES
        Schema::create('abilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pokeapi_id')->unique();
            $table->string('name')->unique();

            $table->jsonb('effect_entries')->nullable();
            $table->jsonb('names')->nullable();

            $table->timestamps();
        });

        // HABILIDADES DE CADA POKÉMON
        Schema::create('pokemon_abilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pokemon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ability_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedTinyInteger('slot');
            $table->boolean('is_hidden')->default(false);

            $table->unique(['pokemon_id', 'slot']);
            $table->unique(['pokemon_id', 'ability_id']);
        });

        // MOVIMIENTOS
        Schema::create('moves', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pokeapi_id')->unique();
            $table->string('name')->unique();

            $table->foreignId('type_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('damage_class')->nullable();
            $table->string('target')->nullable();

            $table->unsignedSmallInteger('power')->nullable();
            $table->unsignedSmallInteger('pp')->nullable();
            $table->unsignedSmallInteger('accuracy')->nullable();
            $table->smallInteger('priority')->default(0);

            $table->jsonb('effect_entries')->nullable();
            $table->jsonb('names')->nullable();

            $table->timestamps();

            $table->index('type_id');
        });

        // MOVIMIENTOS QUE PUEDE APRENDER CADA POKÉMON
        Schema::create('pokemon_moves', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pokemon_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('move_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('learn_method')->nullable();
            $table->unsignedSmallInteger('level_learned_at')->default(0);
            $table->string('version_group')->nullable();

            $table->timestamps();

            $table->index(['pokemon_id', 'move_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pokemon_moves');
        Schema::dropIfExists('pokemon_abilities');
        Schema::dropIfExists('pokemon_types');
        Schema::dropIfExists('pokemon_stats');
        Schema::dropIfExists('pokemon');
        Schema::dropIfExists('moves');
        Schema::dropIfExists('abilities');
        Schema::dropIfExists('pokemon_species');
        Schema::dropIfExists('types');
        Schema::dropIfExists('generations');
    }
};
