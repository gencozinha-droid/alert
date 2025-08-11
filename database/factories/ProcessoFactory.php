<?php

namespace Database\Factories;

use App\Models\Processo;
use App\Models\User;
use App\Models\Apoiador;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Processo>
 */
class ProcessoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtipos = ['obra', 'impedimento', 'reclamacao', 'solicitacao', 'entrega'];
        $status = ['pendente', 'em_andamento', 'concluido', 'recusado', 'cancelado'];
        $fases = ['proposto', 'analisado', 'aprovado', 'em_execucao', 'finalizado'];
        $bairros = ['Centro', 'Vila Nova', 'Jardim das Flores', 'Bairro Industrial', 'Residencial'];

        return [
            'subtipo' => $this->faker->randomElement($subtipos),
            'titulo' => $this->faker->sentence(3, true),
            'descricao' => $this->faker->paragraph(3, true),
            'bairro' => $this->faker->randomElement($bairros),
            'status' => $this->faker->randomElement($status),
            'fase' => $this->faker->randomElement($fases),
            'tags' => $this->faker->randomElements([
                'infraestrutura', 'mobilidade', 'saúde', 'educação', 'segurança',
                'cultura', 'esporte', 'meio ambiente', 'tecnologia', 'social'
            ], $this->faker->numberBetween(1, 3)),
            'responsavel' => $this->faker->name(),
            'anexos' => null,
            'latitude' => $this->faker->optional()->latitude(),
            'longitude' => $this->faker->optional()->longitude(),
            'comentarios' => $this->faker->optional()->randomElements([
                'Processo iniciado com sucesso',
                'Aguardando aprovação',
                'Em análise técnica',
                'Aprovado para execução',
                'Execução iniciada'
            ], $this->faker->numberBetween(0, 2)),
            'historico_fases' => null,
            'apoiador_id' => Apoiador::factory(),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Indicate that the processo is an obra.
     */
    public function obra(): static
    {
        return $this->state(fn (array $attributes) => [
            'subtipo' => 'obra',
            'titulo' => $this->faker->randomElement([
                'Pavimentação da Rua Principal',
                'Iluminação Pública',
                'Construção de Escola',
                'Reforma de Praça',
                'Drenagem de Área'
            ]),
        ]);
    }

    /**
     * Indicate that the processo is an impedimento.
     */
    public function impedimento(): static
    {
        return $this->state(fn (array $attributes) => [
            'subtipo' => 'impedimento',
            'titulo' => $this->faker->randomElement([
                'Falta de Verba Orçamentária',
                'Veto da Prefeitura',
                'Problema Técnico',
                'Restrição Legal',
                'Indisponibilidade de Equipe'
            ]),
        ]);
    }

    /**
     * Indicate that the processo is a reclamacao.
     */
    public function reclamacao(): static
    {
        return $this->state(fn (array $attributes) => [
            'subtipo' => 'reclamacao',
            'titulo' => $this->faker->randomElement([
                'Buraco na Rua',
                'Falta de Iluminação',
                'Lixo Acumulado',
                'Vazamento de Água',
                'Árvore Caída'
            ]),
        ]);
    }

    /**
     * Indicate that the processo is urgent.
     */
    public function urgente(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pendente',
            'fase' => 'proposto',
        ]);
    }

    /**
     * Indicate that the processo is in progress.
     */
    public function emAndamento(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'em_andamento',
            'fase' => 'em_execucao',
        ]);
    }

    /**
     * Indicate that the processo is completed.
     */
    public function concluido(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'concluido',
            'fase' => 'finalizado',
        ]);
    }

    /**
     * Indicate that the processo has coordinates.
     */
    public function comCoordenadas(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
        ]);
    }

    /**
     * Indicate that the processo has attachments.
     */
    public function comAnexos(): static
    {
        return $this->state(fn (array $attributes) => [
            'anexos' => [
                'foto1.jpg',
                'documento.pdf',
                'video.mp4'
            ],
        ]);
    }

    /**
     * Indicate that the processo has comments.
     */
    public function comComentarios(): static
    {
        return $this->state(fn (array $attributes) => [
            'comentarios' => [
                'Processo iniciado em ' . now()->format('d/m/Y'),
                'Análise técnica realizada',
                'Aprovado para execução'
            ],
        ]);
    }
}
