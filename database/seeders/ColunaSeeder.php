<?php

namespace Database\Seeders;

use App\Models\Coluna;
use Illuminate\Database\Seeder;

class ColunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colunas = [
            [
                'nome' => 'A Fazer',
                'descricao' => 'Tarefas que ainda não foram iniciadas',
                'cor' => '#6c757d',
                'icone' => 'fas fa-clock',
                'ordem' => 1,
                'ativa' => true,
                'limite_tarefas' => null
            ],
            [
                'nome' => 'Em Andamento',
                'descricao' => 'Tarefas que estão sendo trabalhadas',
                'cor' => '#007bff',
                'icone' => 'fas fa-play-circle',
                'ordem' => 2,
                'ativa' => true,
                'limite_tarefas' => 5
            ],
            [
                'nome' => 'Em Revisão',
                'descricao' => 'Tarefas que estão sendo revisadas',
                'cor' => '#ffc107',
                'icone' => 'fas fa-eye',
                'ordem' => 3,
                'ativa' => true,
                'limite_tarefas' => 3
            ],
            [
                'nome' => 'Concluída',
                'descricao' => 'Tarefas finalizadas',
                'cor' => '#28a745',
                'icone' => 'fas fa-check-circle',
                'ordem' => 4,
                'ativa' => true,
                'limite_tarefas' => null
            ]
        ];

        foreach ($colunas as $coluna) {
            Coluna::create($coluna);
        }
    }
}
