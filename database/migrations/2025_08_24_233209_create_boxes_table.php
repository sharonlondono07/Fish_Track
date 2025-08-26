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
        Schema::create('boxes', function (Blueprint $table) {
           $table->id();
           $table->foreignId('lot_id')->constrained('lots')->cascadeOnDelete();
           $table->unsignedInteger('numero_caja');
           $table->decimal('peso_tara_kg', 8, 3)->default(0); // peso de la canastilla
           $table->decimal('peso_neto_kg', 10, 3); // peso del pescado por caja
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boxes');
    }
};
