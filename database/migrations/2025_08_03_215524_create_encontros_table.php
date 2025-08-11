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
        Schema::create('encontros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entidade_id')->constrained('entidades')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('titulo');
            $table->text('descricao');
            $table->date('data_encontro');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fim')->nullable();
            $table->string('local')->nullable();
            $table->string('tipo_encontro'); // reunião, evento, visita, parceria
            $table->string('status')->default('agendado'); // agendado, realizado, cancelado, adiado
            $table->text('resultados')->nullable();
            $table->text('proximos_passos')->nullable();
            $table->json('anexos')->nullable(); // fotos, documentos
            $table->json('participantes')->nullable(); // lista de participantes
            $table->timestamps();
            
            $table->index(['entidade_id', 'data_encontro']);
            $table->index(['user_id', 'data_encontro']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encontros');
    }
};
