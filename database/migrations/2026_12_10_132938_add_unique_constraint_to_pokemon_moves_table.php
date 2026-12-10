
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pokemon_moves', function (Blueprint $table) {
            $table->unique(
                [
                    'pokemon_id',
                    'move_id',
                    'learn_method',
                    'version_group',
                ],
                'pokemon_moves_unique_learning'
            );
        });
    }

    public function down(): void
    {
        Schema::table('pokemon_moves', function (Blueprint $table) {
            $table->dropUnique('pokemon_moves_unique_learning');
        });
    }
};
