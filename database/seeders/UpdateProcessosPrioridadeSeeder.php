<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateProcessosPrioridadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Atualizar processos existentes com prioridade padrão 'media'
        DB::table('processos')
            ->whereNull('prioridade')
            ->update(['prioridade' => 'media']);
        
        $this->command->info('Prioridades dos processos atualizadas com sucesso!');
    }
}
