<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('canchas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('distance', 8, 2)->nullable();
            $table->string('sport_type'); // Fútbol 11, Fútbol 7, Básquet, Vóley
            $table->string('grass_type'); // Sintético, Natural
            $table->boolean('has_lighting')->default(false);
            $table->boolean('has_dressing_rooms')->default(false);
            $table->boolean('has_stands')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->decimal('price_per_hour', 8, 2);
            $table->integer('availability_status'); // 0: ocupada, 1: disponible, 2: mantenimiento
            $table->integer('rating')->nullable();
            $table->integer('reviews_count')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canchas');
    }
};
