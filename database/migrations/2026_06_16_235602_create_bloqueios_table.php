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
        Schema::create('bloqueios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ong_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doador_id')->constrained('users')->cascadeOnDelete();
            $table->string('demanda_titulo');
            $table->unsignedInteger('quantidade');
            $table->text('motivo');
            $table->timestamps();

            $table->unique(['ong_id', 'doador_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloqueios');
    }
};
