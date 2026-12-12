<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jogadores', function (Blueprint $table) {
            $table->string('nacionalidade', 40)->after('nome');
            $table->string('pe_preferido', 10)->nullable();
            $table->unsignedSmallInteger('jogos')->nullable();
            $table->unsignedSmallInteger('golos')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('jogadores', function (Blueprint $table) {
            $table->dropColumn(['nacionalidade', 'pe_preferido', 'jogos', 'golos']);
        });
    }
};