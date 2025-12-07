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
        Schema::create('pointages', function (Blueprint $table) {
            $table->id();
            $table->string('matricule', 20);
            $table->dateTime('date');
            $table->unsignedBigInteger('tab_id')->nullable();
            $table->string('matiere', 100);
            $table->text('observation')->nullable();
            $table->text('mention');
            $table->text('parcours');
            $table->text('niveau');
            $table->text('groupe')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};