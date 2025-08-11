<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('entidades', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('tipo'); // associação, empresa, órgão público, ONG, etc.
            $table->string('cnpj')->nullable();
            $table->string('inscricao_estadual')->nullable();
            $table->text('descricao')->nullable();
            $table->string('endereco');
            $table->string('bairro');
            $table->string('cidade');
            $table->string('estado');
            $table->string('cep');
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('responsavel_nome')->nullable();
            $table->string('responsavel_cargo')->nullable();
            $table->string('responsavel_telefone')->nullable();
            $table->string('responsavel_email')->nullable();
            $table->string('status')->default('ativo'); // ativo, inativo, pendente
            $table->text('observacoes')->nullable();
            $table->json('anexos')->nullable(); // fotos, documentos
            $table->json('links_uteis')->nullable(); // links importantes
            $table->date('data_fundacao')->nullable();
            $table->integer('numero_associados')->nullable();
            $table->string('area_atuacao')->nullable(); // saúde, educação, meio ambiente, etc.
            $table->boolean('parceiro_strategico')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('entidades');
    }
};
