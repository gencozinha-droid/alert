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
        Schema::create('gov_links', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('url');
            $table->string('categoria'); // Prefeitura, Câmara, Saúde, etc.
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0);
            $table->string('icone')->nullable(); // classe do ícone (FontAwesome)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gov_links');
    }
}; 