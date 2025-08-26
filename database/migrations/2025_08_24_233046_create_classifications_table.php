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
        Schema::create('processing_steps', function (Blueprint $table) {
         $table->id();
         $table->foreignId('lot_id')->constrained('lots')->cascadeOnDelete();
         $table->enum('tipo', ['rayado','eviscerado','lavado']);
         $table->string('responsable')->nullable();
         $table->dateTime('completado_en');
         $table->text('observaciones')->nullable();
         $table->timestamps();
         
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classifications');
    }
};
