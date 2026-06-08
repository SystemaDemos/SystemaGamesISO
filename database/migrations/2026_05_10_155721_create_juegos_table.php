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
        Schema::create('juegos', function (Blueprint $table) {
            $table->id();
            // Información General
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('genres');
            $table->string('languages');
            $table->string('size'); 
            $table->string('format'); 
            $table->date('release_date')->nullable();

            // Requisitos Mínimos
            $table->string('min_os')->nullable();
            $table->string('min_cpu')->nullable();
            $table->string('min_ram')->nullable();
            $table->string('min_gpu')->nullable();
            $table->string('min_dx')->nullable();
            $table->string('min_storage')->nullable();

            // Requisitos Recomendados
            $table->string('rec_os')->nullable();
            $table->string('rec_cpu')->nullable();
            $table->string('rec_ram')->nullable();
            $table->string('rec_gpu')->nullable();
            $table->string('rec_dx')->nullable();
            $table->string('rec_storage')->nullable();

            // Multimedia
            $table->string('cover_url')->nullable();
            $table->string('trailer_url')->nullable();
            $table->text('screenshots')->nullable(); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juegos');
    }
};
