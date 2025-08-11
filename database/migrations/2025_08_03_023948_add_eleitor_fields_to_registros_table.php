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
        Schema::table('registros', function (Blueprint $table) {
            $table->string('endereco', 500)->nullable()->after('local');
            $table->string('zona_eleitoral', 100)->nullable()->after('endereco');
            $table->string('numero_titulo', 50)->nullable()->after('zona_eleitoral');
            $table->string('foto_perfil')->nullable()->after('numero_titulo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registros', function (Blueprint $table) {
            $table->dropColumn(['endereco', 'zona_eleitoral', 'numero_titulo', 'foto_perfil']);
        });
    }
};
