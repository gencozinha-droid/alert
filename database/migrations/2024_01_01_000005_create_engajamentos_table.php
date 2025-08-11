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
        Schema::create('engajamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apoiador_id')->constrained('apoiadores')->onDelete('cascade');
            $table->enum('rede_social', ['WhatsApp', 'Facebook', 'Instagram']);
            $table->string('tipo_interacao'); // curtida, comentário, compartilhamento, etc.
            $table->text('conteudo')->nullable();
            $table->integer('tempo_resposta_minutos')->nullable();
            $table->text('devolutiva')->nullable();
            $table->enum('sentimento', ['Positivo', 'Neutro', 'Negativo'])->default('Neutro');
            $table->date('data_interacao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('engajamentos');
    }
}; 