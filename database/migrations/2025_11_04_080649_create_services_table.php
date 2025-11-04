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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Nom du service
            $table->text('description')->nullable(); // Description optionnelle
            $table->integer('duration')->nullable()->comment('Durée en minutes');
            $table->decimal('price', 8, 2)->default(0)->comment('Prix du service');
            $table->string('image')->nullable()->comment('Chemin de l’image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
