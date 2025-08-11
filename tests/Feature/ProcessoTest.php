<?php

namespace Tests\Feature;

use App\Models\Processo;
use App\Models\User;
use App\Models\Apoiador;
use App\Models\Bairro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProcessoTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Criar usuário para autenticação
        $this->user = User::factory()->create();
        
        // Criar dados necessários
        Bairro::factory()->create(['nome' => 'Centro']);
        Apoiador::factory()->create();
    }

    /**
     * Teste: Pode acessar a lista de processos
     */
    public function test_pode_acessar_lista_de_processos()
    {
        $response = $this->actingAs($this->user)
                         ->get('/processos');

        $response->assertStatus(200);
        $response->assertViewIs('processos.index');
        $response->assertViewHas('processos');
        $response->assertViewHas('estatisticas');
    }

    /**
     * Teste: Pode acessar formulário de criação
     */
    public function test_pode_acessar_formulario_de_criacao()
    {
        $response = $this->actingAs($this->user)
                         ->get('/processos/create');

        $response->assertStatus(200);
        $response->assertViewIs('processos.create');
        $response->assertViewHas('subtipos');
        $response->assertViewHas('status');
        $response->assertViewHas('fases');
    }

    /**
     * Teste: Pode criar processo com dados válidos
     */
    public function test_pode_criar_processo_com_dados_validos()
    {
        $dados = [
            'subtipo' => 'obra',
            'titulo' => 'Pavimentação da Rua Principal',
            'descricao' => 'Pavimentação da rua principal do bairro Centro',
            'status' => 'pendente',
            'fase' => 'proposto',
            'bairro' => 'Centro',
            'responsavel' => 'João Silva',
            'tags' => 'infraestrutura, mobilidade',
            'comentario_inicial' => 'Solicitação inicial do processo'
        ];

        $response = $this->actingAs($this->user)
                         ->post('/processos', $dados);

        $response->assertRedirect('/processos');
        $this->assertDatabaseHas('processos', [
            'titulo' => 'Pavimentação da Rua Principal',
            'subtipo' => 'obra',
            'status' => 'pendente',
            'fase' => 'proposto'
        ]);
    }

    /**
     * Teste: Não pode criar processo sem título
     */
    public function test_nao_pode_criar_processo_sem_titulo()
    {
        $dados = [
            'subtipo' => 'obra',
            'descricao' => 'Descrição do processo',
            'status' => 'pendente',
            'fase' => 'proposto'
        ];

        $response = $this->actingAs($this->user)
                         ->post('/processos', $dados);

        $response->assertSessionHasErrors(['titulo']);
        $this->assertDatabaseMissing('processos', $dados);
    }

    /**
     * Teste: Não pode criar processo sem subtipo
     */
    public function test_nao_pode_criar_processo_sem_subtipo()
    {
        $dados = [
            'titulo' => 'Processo Teste',
            'descricao' => 'Descrição do processo',
            'status' => 'pendente',
            'fase' => 'proposto'
        ];

        $response = $this->actingAs($this->user)
                         ->post('/processos', $dados);

        $response->assertSessionHasErrors(['subtipo']);
    }

    /**
     * Teste: Pode visualizar processo existente
     */
    public function test_pode_visualizar_processo_existente()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)
                         ->get("/processos/{$processo->id}");

        $response->assertStatus(200);
        $response->assertViewIs('processos.show');
        $response->assertViewHas('processo');
    }

    /**
     * Teste: Pode editar processo existente
     */
    public function test_pode_editar_processo_existente()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)
                         ->get("/processos/{$processo->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('processos.edit');
        $response->assertViewHas('processo');
    }

    /**
     * Teste: Pode atualizar processo com dados válidos
     */
    public function test_pode_atualizar_processo_com_dados_validos()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id
        ]);

        $dadosAtualizados = [
            'titulo' => 'Título Atualizado',
            'descricao' => 'Descrição atualizada',
            'status' => 'em_andamento',
            'fase' => 'analisado'
        ];

        $response = $this->actingAs($this->user)
                         ->put("/processos/{$processo->id}", $dadosAtualizados);

        $response->assertRedirect("/processos/{$processo->id}");
        $this->assertDatabaseHas('processos', [
            'id' => $processo->id,
            'titulo' => 'Título Atualizado',
            'status' => 'em_andamento',
            'fase' => 'analisado'
        ]);
    }

    /**
     * Teste: Pode filtrar processos por subtipo
     */
    public function test_pode_filtrar_processos_por_subtipo()
    {
        // Criar processos de diferentes tipos
        Processo::factory()->create(['subtipo' => 'obra']);
        Processo::factory()->create(['subtipo' => 'impedimento']);
        Processo::factory()->create(['subtipo' => 'obra']);

        $response = $this->actingAs($this->user)
                         ->get('/processos?subtipo=obra');

        $response->assertStatus(200);
        $response->assertViewHas('processos');
        
        // Verificar se apenas processos do tipo 'obra' são retornados
        $processos = $response->viewData('processos');
        foreach ($processos as $processo) {
            $this->assertEquals('obra', $processo->subtipo);
        }
    }

    /**
     * Teste: Pode filtrar processos por status
     */
    public function test_pode_filtrar_processos_por_status()
    {
        Processo::factory()->create(['status' => 'pendente']);
        Processo::factory()->create(['status' => 'em_andamento']);
        Processo::factory()->create(['status' => 'pendente']);

        $response = $this->actingAs($this->user)
                         ->get('/processos?status=pendente');

        $response->assertStatus(200);
        
        $processos = $response->viewData('processos');
        foreach ($processos as $processo) {
            $this->assertEquals('pendente', $processo->status);
        }
    }

    /**
     * Teste: Pode buscar processos por texto
     */
    public function test_pode_buscar_processos_por_texto()
    {
        Processo::factory()->create(['titulo' => 'Pavimentação da Rua A']);
        Processo::factory()->create(['titulo' => 'Iluminação da Rua B']);
        Processo::factory()->create(['titulo' => 'Pavimentação da Rua C']);

        $response = $this->actingAs($this->user)
                         ->get('/processos?search=Pavimentação');

        $response->assertStatus(200);
        
        $processos = $response->viewData('processos');
        foreach ($processos as $processo) {
            $this->assertStringContainsString('Pavimentação', $processo->titulo);
        }
    }

    /**
     * Teste: Pode avançar fase do processo
     */
    public function test_pode_avancar_fase_do_processo()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id,
            'fase' => 'proposto'
        ]);

        $response = $this->actingAs($this->user)
                         ->post("/processos/{$processo->id}/avancar-fase", [
                             'comentario' => 'Fase avançada com sucesso'
                         ]);

        $response->assertJson(['success' => true]);
        
        $processo->refresh();
        $this->assertEquals('analisado', $processo->fase);
    }

    /**
     * Teste: Pode adicionar comentário ao processo
     */
    public function test_pode_adicionar_comentario_ao_processo()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id
        ]);

        $comentario = 'Novo comentário adicionado';

        $response = $this->actingAs($this->user)
                         ->post("/processos/{$processo->id}/comentario", [
                             'comentario' => $comentario
                         ]);

        $response->assertJson(['success' => true]);
        
        $processo->refresh();
        $this->assertContains($comentario, $processo->comentarios);
    }

    /**
     * Teste: Pode atualizar status do processo
     */
    public function test_pode_atualizar_status_do_processo()
    {
        $processo = Processo::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pendente'
        ]);

        $response = $this->actingAs($this->user)
                         ->patch("/processos/{$processo->id}/status", [
                             'status' => 'em_andamento'
                         ]);

        $response->assertJson(['success' => true]);
        
        $processo->refresh();
        $this->assertEquals('em_andamento', $processo->status);
    }

    /**
     * Teste: Não pode acessar processos sem autenticação
     */
    public function test_nao_pode_acessar_processos_sem_autenticacao()
    {
        $response = $this->get('/processos');
        $response->assertRedirect('/login');
    }

    /**
     * Teste: Estatísticas são calculadas corretamente
     */
    public function test_estatisticas_sao_calculadas_corretamente()
    {
        // Criar processos de diferentes tipos
        Processo::factory()->create(['subtipo' => 'obra']);
        Processo::factory()->create(['subtipo' => 'obra']);
        Processo::factory()->create(['subtipo' => 'impedimento']);
        Processo::factory()->create(['status' => 'pendente']);
        Processo::factory()->create(['status' => 'pendente']);

        $response = $this->actingAs($this->user)
                         ->get('/processos');

        $estatisticas = $response->viewData('estatisticas');
        
        $this->assertEquals(5, $estatisticas['total']);
        $this->assertEquals(2, $estatisticas['obras']);
        $this->assertEquals(1, $estatisticas['impedimentos']);
        $this->assertEquals(2, $estatisticas['urgentes']);
    }

    /**
     * Teste: Paginação funciona corretamente
     */
    public function test_paginacao_funciona_corretamente()
    {
        // Criar mais processos que o limite por página
        Processo::factory()->count(15)->create();

        $response = $this->actingAs($this->user)
                         ->get('/processos');

        $processos = $response->viewData('processos');
        
        $this->assertLessThanOrEqual(12, $processos->count());
        $this->assertTrue($processos->hasPages());
    }
}
