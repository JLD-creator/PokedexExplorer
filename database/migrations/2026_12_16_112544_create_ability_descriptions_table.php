
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ability_descriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ability_id')
                ->unique()
                ->constrained('abilities')
                ->cascadeOnDelete();

            $table->text('short_description');
            $table->text('detailed_description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ability_descriptions');
    }
};
