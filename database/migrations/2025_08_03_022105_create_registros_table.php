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
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('bairro_id')->constrained('bairros')->onDelete('cascade');
            $table->enum('tipo_atividade', ['visita', 'evento', 'reuniao', 'campanha', 'outro']);
            $table->date('data_atividade');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fim')->nullable();
            $table->text('descricao');
            $table->string('local', 500)->nullable();
            $table->text('participantes')->nullable();
            $table->text('resultados')->nullable();
            $table->text('observacoes')->nullable();
            $table->json('fotos')->nullable();
            $table->json('documentos')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
