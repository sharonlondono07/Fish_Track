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
        Schema::create('lots', function (Blueprint $table) {
        $table->id();
        $table->string('codigo')->unique();
        $table->dateTime('captura_fecha_hora');
        $table->string('estanque')->nullable();
        $table->string('metodo')->default('chinchorro');
        $table->unsignedInteger('cantidad_peces');
        $table->decimal('peso_bruto_kg', 10, 3); // peso inicial total
        $table->text('notas')->nullable();
        $table->enum('estado', ['captura','procesando','finalizado'])->default('captura');
        $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
