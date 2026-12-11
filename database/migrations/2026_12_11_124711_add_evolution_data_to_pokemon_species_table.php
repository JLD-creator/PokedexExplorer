
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pokemon_species', function (Blueprint $table) {
            $table->unsignedInteger('evolution_chain_id')
                ->nullable()
                ->index();

            $table->jsonb('evolution_details')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pokemon_species', function (Blueprint $table) {
            $table->dropColumn([
                'evolution_chain_id',
                'evolution_details',
            ]);
        });
    }
};
