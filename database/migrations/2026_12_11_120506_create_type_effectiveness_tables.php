
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('type_effectivenesses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('generation_id')
                ->constrained('generations')
                ->restrictOnDelete();

            $table->foreignId('attacking_type_id')
                ->constrained('types')
                ->restrictOnDelete();

            $table->foreignId('defending_type_id')
                ->constrained('types')
                ->restrictOnDelete();

            $table->decimal('multiplier', 3, 2);

            $table->timestamps();

            $table->unique(
                [
                    'generation_id',
                    'attacking_type_id',
                    'defending_type_id',
                ],
                'type_effectiveness_unique'
            );

            $table->index(
                ['attacking_type_id', 'generation_id'],
                'type_effectiveness_attack_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_effectivenesses');
    }
};
