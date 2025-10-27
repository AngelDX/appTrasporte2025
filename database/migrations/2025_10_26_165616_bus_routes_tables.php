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
         // Tabla de rutas
        Schema::create('bus_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ej: "Ruta 1"
            $table->string('number')->unique(); // Número de ruta
            $table->string('color', 7)->default('#FF0000'); // Color en hex
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabla de paradas
        Schema::create('bus_stops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // Tabla intermedia: rutas y sus paradas con orden
        Schema::create('bus_route_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_route_id')->constrained()->onDelete('cascade');
            $table->foreignId('bus_stop_id')->constrained()->onDelete('cascade');
            $table->integer('order'); // Orden de la parada en la ruta
            $table->integer('estimated_minutes')->default(0); // Tiempo estimado desde parada anterior
            $table->timestamps();
        });

        // Tabla de puntos de ruta (para dibujar la línea en el mapa)
        Schema::create('route_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_route_id')->constrained()->onDelete('cascade');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('sequence'); // Orden del punto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_points');
        Schema::dropIfExists('bus_route_stops');
        Schema::dropIfExists('bus_stops');
        Schema::dropIfExists('bus_routes');
    }
};
