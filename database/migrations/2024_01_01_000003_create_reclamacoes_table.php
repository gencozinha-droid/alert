<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reclamacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apoiador_id')->constrained('apoiadores')->onDelete('cascade');
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('status', ['Aberto', 'Em Andamento', 'Feito', 'Impossível', 'Cancelado'])->default('Aberto');
            $table->text('descricao_atendimento')->nullable();
            $table->string('responsavel')->nullable();
            $table->text('comentario_status')->nullable();
            $table->integer('pontuacao')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reclamacoes');
    }
}; 