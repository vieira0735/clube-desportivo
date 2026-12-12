<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipa_id')->constrained('equipas')->cascadeOnDelete();
            $table->string('nome', 100);
            $table->string('posicao', 20);
            $table->unsignedTinyInteger('numero');
            $table->date('data_nascimento');
            $table->unsignedSmallInteger('altura_cm')->nullable();
            $table->text('biografia');
            $table->unique(['equipa_id', 'numero']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogadores');
    }
};
