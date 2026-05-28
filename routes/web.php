<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApoiadorController;
use App\Http\Controllers\ReclamacaoController;
use App\Http\Controllers\ComunicacaoController;
use App\Http\Controllers\EngajamentoController;
use App\Http\Controllers\InteracaoController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SecretariaController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\ImpedimentoController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\MapeamentoController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\DistritoController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\ProcessoController;
use App\Http\Controllers\RelatorioPersonalizadoController;
use App\Http\Controllers\EntidadeController;
use App\Http\Controllers\EncontroController;
use App\Http\Controllers\ContatoEntidadeController;
use App\Http\Controllers\SolicitacaoController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\BairroController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ProjetoLeiController;
use App\Http\Controllers\LeiController;
use App\Http\Controllers\TerritorioController;
use App\Http\Controllers\FinancaController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GrupoAcaoController;
use App\Http\Controllers\EquipeGabineteController;
use App\Http\Controllers\LayoutConfigController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BannerController;

// Serve arquivos de storage diretamente (contorna limitação do built-in server no Windows)
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
    return response()->file($fullPath, ['Content-Type' => $mime]);
})->where('path', '.*')->name('storage.serve');

// Rotas públicas
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Rota para regenerar CSRF token
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

// Rota de teste
Route::get('/test', function () {
    if (auth()->check()) {
        return 'Usuário autenticado: ' . auth()->user()->name;
    } else {
        return 'Usuário não autenticado';
    }
});

// Autenticação
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Rotas da aplicação (acesso livre para navegação)
Route::group([], function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Apoiadores
    Route::resource('apoiadores', ApoiadorController::class);
    Route::get('apoiadores/{apoiador}/documentos/download/{documento}', [ApoiadorController::class, 'downloadDocumento'])
        ->name('documentos.download');
    
    // Reclamações
    Route::resource('reclamacoes', ReclamacaoController::class);
    Route::patch('reclamacoes/{reclamacao}/status', [ReclamacaoController::class, 'updateStatus'])
        ->name('reclamacoes.update-status');
    Route::get('reclamacoes/relatorio', [ReclamacaoController::class, 'relatorio'])
        ->name('reclamacoes.relatorio');
    
    // Interações - CRM Político (unifica Comunicação, Engajamento e Registros)
    Route::get('interacoes', [InteracaoController::class, 'index'])->name('interacoes.index');
    Route::get('interacoes/{apoiador}', [InteracaoController::class, 'show'])->name('interacoes.show');
    Route::get('interacoes/timeline', [InteracaoController::class, 'timeline'])->name('interacoes.timeline');
    Route::get('interacoes/relatorio', [InteracaoController::class, 'relatorio'])->name('interacoes.relatorio');
    
    // Engajamento - Specific routes MUST come before resource routes
    Route::get('engajamentos/relatorio', [EngajamentoController::class, 'relatorio'])->name('engajamentos.relatorio');
    Route::get('engajamentos/por-apoiador/{apoiador}', [EngajamentoController::class, 'porApoiador'])->name('engajamentos.por-apoiador');
    Route::resource('engajamentos', EngajamentoController::class);

    // Comunicação
    Route::resource('comunicacao', ComunicacaoController::class);
    Route::get('comunicacao/relatorio', [ComunicacaoController::class, 'relatorio'])->name('comunicacao.relatorio');
    Route::post('comunicacao/gerar-mensagem', [ComunicacaoController::class, 'gerarMensagem'])->name('comunicacao.gerar-mensagem');
    Route::post('comunicacao/enviar-mensagem', [ComunicacaoController::class, 'enviarMensagem'])->name('comunicacao.enviar-mensagem');

    // Encontros
    Route::resource('encontros', EncontroController::class);
    Route::get('encontros/por-entidade/{entidade}', [EncontroController::class, 'porEntidade'])->name('encontros.por-entidade');
    Route::get('encontros/{encontro}/download-anexo/{index}', [EncontroController::class, 'downloadAnexo'])->name('encontros.download-anexo');
    Route::delete('encontros/{encontro}/remover-anexo/{index}', [EncontroController::class, 'removerAnexo'])->name('encontros.remover-anexo');

    // Contatos de Entidades
    Route::resource('contatos-entidades', ContatoEntidadeController::class);
    Route::get('contatos-entidades/por-entidade/{entidade}', [ContatoEntidadeController::class, 'porEntidade'])->name('contatos-entidades.por-entidade');
    Route::patch('contatos-entidades/{contatoEntidade}/toggle-principal', [ContatoEntidadeController::class, 'togglePrincipal'])->name('contatos-entidades.toggle-principal');
    Route::patch('contatos-entidades/{contatoEntidade}/toggle-ativo', [ContatoEntidadeController::class, 'toggleAtivo'])->name('contatos-entidades.toggle-ativo');

    // Solicitações
    Route::resource('solicitacoes', SolicitacaoController::class);

    // Entregas
    Route::resource('entregas', EntregaController::class);

    // Tarefas
    Route::resource('tarefas', TarefaController::class);

    // Calendário
    Route::get('calendario', [CalendarioController::class, 'index'])->name('calendario.index');

    // Usuários
    Route::resource('usuarios', UsuarioController::class);
    Route::post('perfil/foto', [UsuarioController::class, 'updateProfilePhoto'])->name('perfil.foto');

    // Bairros
    Route::resource('bairros', BairroController::class);

    // AGENDA E DEMANDAS - Novo Módulo
    Route::resource('agenda', AgendaController::class);
    Route::get('agenda/relatorio', [AgendaController::class, 'relatorio'])->name('agenda.relatorio');
    
    // Grupos de Ações
    Route::resource('grupo-acoes', GrupoAcaoController::class);
    Route::get('grupo-acoes/relatorio', [GrupoAcaoController::class, 'relatorio'])->name('grupo-acoes.relatorio');
    
    // Equipe do Gabinete
    Route::get('equipe-gabinete/relatorio', [EquipeGabineteController::class, 'relatorio'])->name('equipe-gabinete.relatorio');
    Route::resource('equipe-gabinete', EquipeGabineteController::class);

    // ROTAS FALTANTES - Adicionando rotas que estão sendo referenciadas no sidebar
    // Projetos de Lei
    Route::resource('projetos-lei', ProjetoLeiController::class);
    
    // Leis
    Route::resource('leis', LeiController::class);
    
    // Território
    Route::get('territorio/analise', [TerritorioController::class, 'analise'])->name('territorio.analise');
    
    // Finanças
    Route::resource('financas', FinancaController::class);
    
    // Tarefas - Rota adicional
    Route::get('tarefas/lista', [TarefaController::class, 'lista'])->name('tarefas.lista');
    
         // Dashboard - Rotas adicionais
     Route::get('dashboard/analise', [DashboardController::class, 'analise'])->name('dashboard.analise');
     Route::get('dashboard/solicitacoes', [DashboardController::class, 'solicitacoes'])->name('dashboard.solicitacoes');
     Route::get('dashboard/reclamacoes', [DashboardController::class, 'reclamacoes'])->name('dashboard.reclamacoes');
     Route::get('dashboard/kanban', [DashboardController::class, 'kanban'])->name('dashboard.kanban');
     Route::get('dashboard/assessor', [DashboardController::class, 'assessor'])->name('dashboard.assessor');

    // Configurações
    Route::get('configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::post('configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');
    Route::get('configuracoes/cache', [ConfiguracaoController::class, 'cache'])->name('configuracoes.cache');
    Route::post('configuracoes/limpar-cache', [ConfiguracaoController::class, 'limparCache'])->name('configuracoes.limpar-cache');
    Route::get('configuracoes/logs', [ConfiguracaoController::class, 'logs'])->name('configuracoes.logs');
    Route::get('configuracoes/logs/{filename}/download', [ConfiguracaoController::class, 'downloadLog'])->name('configuracoes.download-log');

    // Área Administrativa
    Route::get('admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('area-administrativa', fn () => redirect()->route('admin.index'))->name('area-administrativa');

    // Admin — Atividades Recentes (dashboard)
    Route::prefix('admin/atividades-recentes')->name('admin.atividades.')->group(function () {
        Route::get('/',           [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'index'])  ->name('index');
        Route::get('/criar',      [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'create']) ->name('create');
        Route::post('/',          [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'store'])  ->name('store');
        Route::get('/{atividade}/editar', [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'edit'])   ->name('edit');
        Route::put('/{atividade}',        [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'update']) ->name('update');
        Route::delete('/{atividade}',     [\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'destroy'])->name('destroy');
        Route::patch('/{atividade}/toggle',[\App\Http\Controllers\Admin\AtividadeRecenteController::class, 'togglePublicado'])->name('toggle');
    });

    // Banner — textos
    Route::get('banner',  [BannerController::class, 'index']) ->name('banner.index');
    Route::put('banner',  [BannerController::class, 'update'])->name('banner.update');

    // Banner — imagens (multi-upload)
    Route::post  ('banner/imagens',                [BannerController::class, 'storeImagem'])  ->name('banner.imagens.store');
    Route::put   ('banner/imagens/{imagem}',        [BannerController::class, 'updateImagem']) ->name('banner.imagens.update');
    Route::patch ('banner/imagens/{imagem}/toggle', [BannerController::class, 'toggleImagem']) ->name('banner.imagens.toggle');
    Route::delete('banner/imagens/{imagem}',        [BannerController::class, 'destroyImagem'])->name('banner.imagens.destroy');
    Route::post  ('banner/imagens/{imagem}/recortar',[BannerController::class, 'recortarImagem'])->name('banner.imagens.recortar');

    // Layout Config (sub-seção da área administrativa)
    Route::get('layout-configs', [LayoutConfigController::class, 'index'])->name('layout-configs.index');
    Route::get('layout-configs/edit', [LayoutConfigController::class, 'edit'])->name('layout-configs.edit');
    Route::put('layout-configs', [LayoutConfigController::class, 'update'])->name('layout-configs.update');

    // Backup
    Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/create', [BackupController::class, 'create'])->name('backup.create');
    Route::post('backup/restore', [BackupController::class, 'restore'])->name('backup.restore');

    // Entidades e Associações
    Route::resource('entidades', EntidadeController::class);
            
    // Impedimentos
    Route::resource('impedimentos', ImpedimentoController::class);
    Route::get('impedimentos/relatorio', [ImpedimentoController::class, 'relatorio'])
        ->name('impedimentos.relatorio');
            
    // Obras
    Route::resource('obras', ObraController::class);
    Route::get('obras/relatorio', [ObraController::class, 'relatorio'])
        ->name('obras.relatorio');
            
    // Mapeamento Eleitoral
    Route::get('mapeamento', [MapeamentoController::class, 'index'])->name('mapeamento.index');
    Route::get('mapeamento/mapa', [MapeamentoController::class, 'mapa'])->name('mapeamento.mapa');
    Route::get('mapeamento/bairro/{id}', [MapeamentoController::class, 'bairro'])->name('mapeamento.bairro');
    Route::get('mapeamento/metas', [MapeamentoController::class, 'metas'])->name('mapeamento.metas');
    Route::get('mapeamento/relatorio', [MapeamentoController::class, 'relatorio'])->name('mapeamento.relatorio');
            
    // Distritos de Maricá
    Route::get('distritos', [DistritoController::class, 'index'])->name('distritos.index');
    Route::get('distritos/{distrito}', [DistritoController::class, 'show'])->name('distritos.show');
            
    // Kanban - Gestão de Tarefas (inclui demandas)
    Route::get('kanban', [KanbanController::class, 'index'])->name('kanban.index');
    Route::post('kanban/tarefas', [KanbanController::class, 'store'])->name('kanban.store');
    Route::get('kanban/tarefas/{tarefa}', [KanbanController::class, 'show'])->name('kanban.show');
    Route::put('kanban/tarefas/{tarefa}', [KanbanController::class, 'update'])->name('kanban.update');
    Route::delete('kanban/tarefas/{tarefa}', [KanbanController::class, 'destroy'])->name('kanban.destroy');
    Route::post('kanban/tarefas/{tarefa}/move', [KanbanController::class, 'move'])->name('kanban.move');
    Route::patch('kanban/tarefas/{tarefa}/status', [KanbanController::class, 'updateStatus'])->name('kanban.update-status');
    Route::get('kanban/relatorio', [KanbanController::class, 'relatorio'])->name('kanban.relatorio');
            
    // Processos - Unifica Obras, Impedimentos, Reclamações, Solicitações e Entregas
    Route::resource('processos', ProcessoController::class);
    Route::patch('processos/{processo}/status', [ProcessoController::class, 'updateStatus'])->name('processos.update-status');
    Route::post('processos/{processo}/comentario', [ProcessoController::class, 'addComentario'])->name('processos.add-comentario');
    Route::post('processos/{processo}/avancar-fase', [ProcessoController::class, 'avancarFase'])->name('processos.avancar-fase');
    Route::get('processos/{processo}/json', [ProcessoController::class, 'json'])->name('processos.json');
    Route::get('processos/relatorio', [ProcessoController::class, 'relatorio'])->name('processos.relatorio');
            
    // Relatórios Personalizados
    Route::get('relatorios-personalizados', [RelatorioPersonalizadoController::class, 'index'])->name('relatorios-personalizados.index');
    Route::post('relatorios-personalizados/gerar', [RelatorioPersonalizadoController::class, 'gerar'])->name('relatorios-personalizados.gerar');
    Route::get('relatorios-personalizados/graficos', [RelatorioPersonalizadoController::class, 'graficos'])->name('relatorios-personalizados.graficos');
    Route::post('relatorios-personalizados/exportar-excel', [RelatorioPersonalizadoController::class, 'exportarExcel'])->name('relatorios-personalizados.excel');
    Route::post('relatorios-personalizados/exportar-pdf', [RelatorioPersonalizadoController::class, 'exportarPDF'])->name('relatorios-personalizados.pdf');
    Route::get('relatorios-personalizados/bairros-autocomplete', [RelatorioPersonalizadoController::class, 'bairrosAutocomplete'])->name('relatorios-personalizados.bairros');
    Route::get('relatorios-personalizados/estatisticas-gerais', [RelatorioPersonalizadoController::class, 'estatisticasGerais'])->name('relatorios-personalizados.estatisticas');
            
    // Projetos e Ações - Unifica Obras, Impedimentos, Reclamações, Solicitações e Entregas
    Route::resource('projetos', ProjetoController::class);
    Route::patch('projetos/{projeto}/status', [ProjetoController::class, 'updateStatus'])->name('projetos.update-status');
    Route::get('projetos/relatorio', [ProjetoController::class, 'relatorio'])->name('projetos.relatorio');
            
    // Registros de Atividades
    Route::resource('registros', RegistroController::class);
    Route::get('registros/relatorio', [RegistroController::class, 'relatorio'])->name('registros.relatorio');
    Route::get('registros/bairro/{bairroId}', [RegistroController::class, 'bairro'])->name('registros.bairro');
    Route::get('registros/{id}/download/{tipo}/{index}', [RegistroController::class, 'download'])->name('registros.download');
    
    // Portais Públicos
    Route::resource('portais', PortalController::class);
    Route::patch('portais/{portal}/toggle-status', [PortalController::class, 'toggleStatus'])
        ->name('portais.toggle-status');
    Route::get('portais/categoria/{categoria}', [PortalController::class, 'porCategoria'])
        ->name('portais.por-categoria');
    Route::get('portais/dashboard', [PortalController::class, 'dashboard'])
        ->name('portais.dashboard');
    
    // Secretarias & Órgãos
    Route::resource('secretarias', SecretariaController::class);
    Route::patch('secretarias/{secretaria}/toggle-status', [SecretariaController::class, 'toggleStatus'])
        ->name('secretarias.toggle-status');
    Route::get('secretarias/categoria/{categoria}', [SecretariaController::class, 'porCategoria'])
        ->name('secretarias.por-categoria');
    Route::get('secretarias/dashboard', [SecretariaController::class, 'dashboard'])
        ->name('secretarias.dashboard');
    Route::get('secretarias/search', [SecretariaController::class, 'search'])
        ->name('secretarias.search');
    
    // Relatórios
    Route::get('relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
    Route::get('relatorios/apoiadores', [RelatorioController::class, 'apoiadores'])->name('relatorios.apoiadores');
    Route::get('relatorios/reclamacoes', [RelatorioController::class, 'reclamacoes'])->name('relatorios.reclamacoes');
    Route::get('relatorios/engajamento', [RelatorioController::class, 'engajamento'])->name('relatorios.engajamento');
    Route::get('relatorios/dashboard', [RelatorioController::class, 'dashboard'])->name('relatorios.dashboard');
    Route::get('relatorios/exportar/pdf/{tipo}', [RelatorioController::class, 'exportarPDF'])->name('relatorios.exportar-pdf');
    Route::get('relatorios/exportar/excel/{tipo}', [RelatorioController::class, 'exportarExcel'])->name('relatorios.exportar-excel');
});

// Rotas da API para AJAX
Route::prefix('api')->group(function () {
    Route::get('dashboard/stats', [DashboardController::class, 'getStats']);
    Route::get('reclamacoes/chart-data', [ReclamacaoController::class, 'getChartData']);
}); 