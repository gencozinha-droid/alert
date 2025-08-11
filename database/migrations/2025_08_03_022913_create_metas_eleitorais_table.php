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
        Schema::create('metas_eleitorais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bairro_id')->constrained('bairros')->onDelete('cascade');
            $table->integer('meta_apoiadores');
            $table->decimal('meta_percentual', 5, 2)->nullable();
            $table->date('data_limite')->nullable();
            $table->text('estrategia')->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('status', ['ativa', 'concluida', 'cancelada'])->default('ativa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metas_eleitorais');
    }
};
