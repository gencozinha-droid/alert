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
        Schema::create('reclamacao_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reclamacao_id')->constrained('reclamacoes')->onDelete('cascade');
            $table->string('status_anterior')->nullable();
            $table->string('status_novo');
            $table->text('comentario')->nullable();
            $table->foreignId('atualizado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamacao_status_logs');
    }
}; 