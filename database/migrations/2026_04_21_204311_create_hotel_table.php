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
        Schema::create('hotel', function (Blueprint $table) {
            $table->id();
            $table->string('Nombre');
            $table->string('Direcccion');
            $table->integer('telefono');
            $table->integer('año');

            $table->foreignId('categoria_id')->constrained('categoria')->onDelete('cascade');
            $table->foreignId('id_habitacion')->references('id')->on('habitacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel');
    }
};
