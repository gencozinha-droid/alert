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
        Schema::table('apoiadores', function (Blueprint $table) {
            $table->foreignId('bairro_id')->nullable()->constrained('bairros')->onDelete('set null');
            $table->enum('genero', ['masculino', 'feminino', 'outro'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apoiadores', function (Blueprint $table) {
            $table->dropForeign(['bairro_id']);
            $table->dropColumn(['bairro_id', 'genero']);
        });
    }
}; 