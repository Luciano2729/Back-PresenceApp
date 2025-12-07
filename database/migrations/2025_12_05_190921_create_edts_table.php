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
        Schema::create('edts', function (Blueprint $table) {
            $table->id();             
            $table->date('date'); 
            $table->string('matiere', 100); 
            $table->integer('heure_debut'); 
            $table->string('salle', 50); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edts');
    }
};