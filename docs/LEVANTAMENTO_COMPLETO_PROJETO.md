# LEVANTAMENTO COMPLETO DO PROJETO ALERT
## Mapa Detalhado de Views, Funções, Menus e Fluxos

**Data:** 24 de Janeiro de 2026  
**Versão:** 1.0

---

## ÍNDICE GERAL

1. [Estrutura do Menu Lateral (Sidebar)](#estrutura-do-menu-lateral)
2. [Mapeamento Completo de Views](#mapeamento-completo-de-views)
3. [Fluxos e Relacionamentos](#fluxos-e-relacionamentos)
4. [Botões e Ações por Página](#botões-e-ações-por-página)
5. [Onde os Dados são Salvos](#onde-os-dados-são-salvos)
6. [Diagrama de Navegação](#diagrama-de-navegação)

---

## ESTRUTURA DO MENU LATERAL

O menu lateral está organizado em **7 seções principais** com **accordions** (acordeons) para melhor organização:

### 1. GESTÃO DE PESSOAS E COMUNIDADE

#### 1.1 Apoiadores e Contatos
- **Gestão de Apoiadores** (`apoiadores.index`)
- **Gestão de Contatos Gerais** (`interacoes.index`)

#### 1.2 Entidades e Associações
- **Gestão de Entidades** (`entidades.index`)
- **Contatos de Entidades** (`contatos-entidades.index`)

#### 1.3 Engajamento e Comunicação
- **Gestão de Engajamentos** (`engajamentos.index`)
- **Comunicação** (`comunicacao.index`)

### 2. LEGISLAÇÃO E PROJETOS

#### 2.1 Ações e Projetos
- **Gestão de Processos** (`processos.index`)
- **Gestão de Obras** (`obras.index`)
- **Impedimentos** (`impedimentos.index`)
- **Entregas** (`entregas.index`)

#### 2.2 Monitoramento Legislativo
- **Projetos de Lei** (`projetos-lei.index`)
- **Base de Dados de Leis** (`leis.index`)

#### 2.3 Eventos e Pautas
- **Encontros e Reuniões** (`encontros.index`)
- **Calendário de Eventos** (`calendario.index`)

### 3. TERRITÓRIO
- **Mapeamento de Distritos** (`bairros.index`)
- **Análise por Território** (`territorio.analise`)

### 4. AGENDA E DEMANDAS

#### 4.1 Agenda Diária
- **Compromissos** (`agenda.index`)
- **Relatório de Agenda** (`agenda.relatorio`)

#### 4.2 Grupos de Ações
- **Gestão de Ações** (`grupo-acoes.index`)
- **Relatório de Ações** (`grupo-acoes.relatorio`)

#### 4.3 Equipe do Gabinete
- **Gestão da Equipe** (`equipe-gabinete.index`)
- **Relatório da Equipe** (`equipe-gabinete.relatorio`)

### 5. GESTÃO INTERNA E TAREFAS

#### 5.1 Tarefas e Processos
- **Gestão de Tarefas** (`tarefas.index`)
- **Solicitações** (`solicitacoes.index`)
- **Reclamações** (`reclamacoes.index`)

#### 5.2 Finanças e Recursos
- **Prestação de Contas** (`financas.index`)
- **Portais Públicos** (`portais.index`)
- **Secretarias e Órgãos** (`secretarias.index`)

### 6. ANÁLISES E RELATÓRIOS
- **Relatórios Gerais** (`relatorios.index`)
- **Relatórios Personalizados** (`relatorios-personalizados.index`)

### 7. DASHBOARDS
- **Análise de Dados** (`dashboard.analise`)
- **Kanban** (`dashboard.kanban`)

### 8. SISTEMA (Fora dos Accordions)
- **Configurações** (`configuracoes.index`)
- **Área Administrativa** (`area-administrativa`)
- **Backup** (`backup.index`)
- **Usuários** (`usuarios.index`)

---

## MAPEAMENTO COMPLETO DE VIEWS

### 1. GESTÃO DE PESSOAS E COMUNIDADE

#### 1.1.1 Gestão de Apoiadores

**Rota:** `/apoiadores`  
**Controller:** `ApoiadorController`  
**Views:** `apoiadores/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

##### **Página: Lista de Apoiadores** (`apoiadores.index`)

**O que exibe:**
- Tabela com apoiadores paginados (15 por página)
- Colunas: Nome, Email, Telefone, Cidade, Status, Documentos, Ações
- Avatar com inicial do nome
- Badge de status (Ativo/Inativo)
- Contador de documentos por apoiador

**Botões e Ações:**
- **"Novo Apoiador"** (canto superior direito) → Redireciona para `apoiadores.create`
- **Ícone de olho** → Visualizar detalhes (`apoiadores.show`)
- **Ícone de lápis** → Editar (`apoiadores.edit`)
- **Ícone de lixeira** → Excluir (confirmação antes de excluir)

**Onde salva:**
- Dados salvos na tabela `apoiadores`
- Documentos salvos em `storage/app/public/documentos/` e referência na tabela `documentos`

**Fluxo:**
- `index` → `create` → `store` → `index` (com mensagem de sucesso)
- `index` → `show` → `edit` → `update` → `index`
- `index` → `destroy` → `index` (com confirmação)

##### **Página: Detalhes do Apoiador** (`apoiadores.show`)

**O que exibe:**
- Informações pessoais: Nome, Email, Telefone, Data de Nascimento, Status
- Endereço completo: Endereço, Bairro, Cidade, Estado, CEP
- Avatar grande com inicial
- Estatísticas: Total de Reclamações, Total de Engajamentos
- Lista de documentos anexados (com download)
- Reclamações recentes (últimas 5)

**Botões e Ações:**
- **"Editar"** → `apoiadores.edit`
- **"Voltar"** → `apoiadores.index`
- **"Download"** em cada documento → `documentos.download`

**Relacionamentos:**
- Exibe dados de `reclamacoes` (relacionamento)
- Exibe dados de `engajamentos` (relacionamento)
- Exibe dados de `documentos` (relacionamento)

##### **Página: Criar/Editar Apoiador** (`apoiadores.create` / `edit`)

**Formulário:**
- Nome (obrigatório)
- Email (obrigatório, único)
- Telefone (obrigatório)
- Endereço, Bairro, Cidade, Estado, CEP
- Data de Nascimento
- Upload de documentos (múltiplos arquivos: PDF, DOC, DOCX, JPG, PNG)

**Botões:**
- **"Salvar"** → `store` ou `update` → Redireciona para `index`
- **"Cancelar"** → Volta para `index`

---

#### 1.1.2 Gestão de Contatos Gerais (CRM / Interações)

**Rota:** `/interacoes`  
**Controller:** `InteracaoController`  
**Views:** `interacoes/index.blade.php`, `show.blade.php`, `timeline.blade.php`, `relatorio.blade.php`

##### **Página: Lista de Interações** (`interacoes.index`)

**O que exibe:**
- Cards de estatísticas: Total Apoiadores, Total Interações, Total Mensagens, Total Atividades, Total Reclamações, Total Tarefas
- Tabela de apoiadores com:
  - Nome e Bairro
  - Contato (telefone e email)
  - Última Interação (tempo relativo)
  - Total de Interações (badge + barra de progresso)
  - Status (Ativo/Inativo)

**Botões e Ações:**
- **"Linha do Tempo"** → `interacoes.timeline` (timeline global)
- **"Relatório"** → `interacoes.relatorio`
- **Ícone de relógio** → Ver timeline do apoiador (`interacoes.show`)
- **Ícone de olho** → Ver detalhes do apoiador (`apoiadores.show`)
- **Ícone de lápis** → Editar apoiador (`apoiadores.edit`)

**Dados agregados:**
- Consome: `Apoiador`, `Engajamento`, `Registro`, `Reclamacao`, `Tarefa`, `Obra`
- Não salva dados diretamente, apenas consome e agrega

**Fluxo:**
- `index` → `show` (timeline do apoiador)
- `index` → `timeline` (timeline global)
- `index` → `relatorio` (relatório agregado)

##### **Página: Timeline do Apoiador** (`interacoes.show`)

**O que exibe:**
- Perfil do apoiador
- Timeline unificada ordenada por data (mais recente primeiro):
  - Engajamentos (interações)
  - Registros (atividades)
  - Reclamações
  - Tarefas
  - Obras
- Estatísticas: Total de cada tipo, Média de pontuação, Última interação

**Botões:**
- Links para visualizar cada item da timeline (se aplicável)

**Relacionamentos:**
- Agrega dados de múltiplas tabelas relacionadas ao apoiador

---

#### 1.2.1 Gestão de Entidades

**Rota:** `/entidades`  
**Controller:** `EntidadeController`  
**Views:** `entidades/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD completo de entidades (associações, empresas, órgãos, ONGs, etc.)
- Campos: Nome, Tipo, CNPJ, Endereço, Bairro, Cidade, Estado, CEP, Telefone, Email, Site, Responsável, Status, Área de Atuação, Parceiro Estratégico

**Relacionamentos:**
- Usado em `Encontros` (entidade vinculada)
- Usado em `Contatos de Entidades` (contatos vinculados)

---

#### 1.2.2 Contatos de Entidades

**Rota:** `/contatos-entidades`  
**Controller:** `ContatoEntidadeController`  
**Views:** `contatos-entidades/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD de contatos vinculados a entidades
- Campos: Nome, Cargo, Departamento, Telefone, Celular, Email, WhatsApp, LinkedIn, Observações, Contato Principal, Ativo

**Ações especiais:**
- `togglePrincipal` (PATCH) → Alterna contato principal (desmarca outros da mesma entidade)
- `toggleAtivo` (PATCH) → Alterna status ativo/inativo

---

#### 1.3.1 Gestão de Engajamentos

**Rota:** `/engajamentos`  
**Controller:** `EngajamentoController`  
**Views:** `engajamentos/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- Registra interações com apoiadores
- Campos: Apoiador, Rede Social (WhatsApp, Facebook, Instagram), Tipo de Interação, Conteúdo, Tempo de Resposta (min), Devolutiva, Sentimento (Positivo/Neutro/Negativo), Data

**Relacionamentos:**
- Vinculado a `Apoiador`
- Consumido por `InteracaoController` (CRM)

---

#### 1.3.2 Comunicação

**Rota:** `/comunicacao`  
**Controller:** `ComunicacaoController`  
**Views:** `comunicacao/index.blade.php`, `templates.blade.php`

**O que faz:**
- Tela para gerar e enviar mensagens para apoiadores
- **gerarMensagem** (POST) → Gera mensagem personalizada (feriado, clima, curiosidade, personalizada)
- **enviarMensagem** (POST) → Envia mensagem por canal (WhatsApp, email, SMS)

**Fluxo:**
- Seleciona apoiador → Escolhe template → Gera mensagem → Envia

---

### 2. LEGISLAÇÃO E PROJETOS

#### 2.1.1 Gestão de Processos

**Rota:** `/processos`  
**Controller:** `ProcessoController`  
**Views:** `processos/index.blade.php`, `create.blade.php`

##### **Página: Lista de Processos** (`processos.index`)

**O que exibe:**
- Cards de estatísticas: Total, Obras, Impedimentos, Reclamações, Entregas, Urgentes
- Filtros avançados (accordion expansível):
  - Subtipo (obra, impedimento, reclamação, solicitação, entrega)
  - Status
  - Fase (proposto, analisado, aprovado, em execução, finalizado)
  - Bairro
  - Busca (título, descrição)
- Cards de processos em grid (3 colunas):
  - Ícone e subtipo
  - Título e descrição
  - Status e fase (badges)
  - Responsável
  - Barra de progresso da fase
  - Tags
  - Contadores de anexos e comentários
  - Data de criação

**Botões e Ações:**
- **"Novo Processo"** → `processos.create`
- **"Relatório"** → `processos.relatorio`
- **"Filtrar"** → Aplica filtros (GET)
- **"Limpar"** → Remove filtros
- **"Ver Detalhes"** → `processos.show`
- **"Editar"** → `processos.edit`
- **"Avançar Fase"** → Modal com preview → `processos.avancar-fase` (POST)

**Ações especiais:**
- `updateStatus` (PATCH) → Atualiza status
- `addComentario` (POST) → Adiciona comentário
- `avancarFase` (POST) → Avança fase com comentário obrigatório
- Modal de avançar fase mostra preview do processo, última fase, próximos passos

**Onde salva:**
- Tabela `processos`
- Comentários em tabela relacionada
- Anexos em `storage`

**Relacionamentos:**
- Unifica: Obra, Impedimento, Reclamação, Solicitacao, Entrega (como subtipos)

---

#### 2.1.2 Gestão de Obras

**Rota:** `/obras`  
**Controller:** `ObraController`  
**Views:** `obras/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

**O que faz:**
- CRUD de obras
- Campos: Título, Apoiador, Categoria (infraestrutura, saúde, educação, transporte, segurança, outros), Descrição, Status (prevista, em_andamento, pausada, concluída), Datas (início, previsão conclusão, conclusão), Orçamento, Percentual de Conclusão, Local, Observações

**Relacionamentos:**
- Vinculado a `Apoiador`
- Pode ser representado como `Processo` subtipo "obra"

---

#### 2.1.3 Impedimentos

**Rota:** `/impedimentos`  
**Controller:** `ImpedimentoController`  
**Views:** `impedimentos/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

**O que faz:**
- CRUD de impedimentos (bloqueios para obras/ações)
- Campos: Título, Apoiador, Tipo (infraestrutura, licenciamento, recursos, outros), Descrição, Prioridade, Status (ativo, pendente, resolvido), Datas, Impacto (baixo a muito alto), Observações

---

#### 2.1.4 Entregas

**Rota:** `/entregas`  
**Controller:** `EntregaController`  
**Views:** `entregas/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD de entregas (eventos, obras, serviços, documentos)
- Campos: Apoiador, Tipo, Título, Descrição, Data, Local, Status (pendente, em_andamento, realizada, cancelada), Impacto, Observações, Responsável (user_id)

---

#### 2.2.1 Projetos de Lei

**Rota:** `/projetos-lei`  
**Controller:** `ProjetoLeiController`  
**Views:** `projetos-lei/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**Status:** Estrutura criada, mas **persistência ainda não implementada** (redireciona com mensagem de sucesso)

---

#### 2.2.2 Base de Dados de Leis

**Rota:** `/leis`  
**Controller:** `LeiController`  
**Views:** `leis/index.blade.php`

**Status:** Estrutura criada, mas **persistência ainda não implementada**

---

#### 2.3.1 Encontros e Reuniões

**Rota:** `/encontros`  
**Controller:** `EncontroController`  
**Views:** `encontros/index.blade.php`

**O que faz:**
- CRUD de encontros com entidades
- Campos: Entidade, Título, Descrição, Data, Hora Início/Fim, Local, Tipo (reunião, evento, visita, parceria, apresentação), Status (agendado, realizado, cancelado, adiado), Resultados, Próximos Passos, Participantes, Anexos

**Ações especiais:**
- `downloadAnexo` → Download de anexo
- `removerAnexo` (DELETE) → Remove anexo

**Relacionamentos:**
- Vinculado a `Entidade` e `User`
- Aparece no `Calendario`

---

#### 2.3.2 Calendário de Eventos

**Rota:** `/calendario`  
**Controller:** `CalendarioController`  
**Views:** `calendario/index.blade.php`

**O que faz:**
- Exibe calendário agregando `Encontros` e `Tarefas` (com data limite)
- Janela de ±30 a +90 dias
- API retorna JSON para FullCalendar

**Relacionamentos:**
- Consome `Encontro` e `Tarefa`
- Não cria registros, apenas exibe

---

### 3. TERRITÓRIO

#### 3.1 Mapeamento de Distritos (Bairros)

**Rota:** `/bairros`  
**Controller:** `BairroController`  
**Views:** `bairros/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD de bairros (distritos)
- Campos: Nome, Distrito ID, Descrição, Ativo
- `show` exibe: Detalhes do bairro, Distrito, Apoiadores, Reclamações, Estatísticas

**Relacionamentos:**
- Usado em `Apoiador`, `Reclamacao`, `Entidade`, `Territorio`

---

#### 3.2 Análise por Território

**Rota:** `/territorio/analise`  
**Controller:** `TerritorioController`  
**Views:** `territorio/analise.blade.php`

**O que faz:**
- Análise territorial com filtros: Bairro, Status, Período
- Calcula: Estatísticas gerais, Dados por bairro (apoiadores, taxa de engajamento, última interação, status)

**Relacionamentos:**
- Usa `Apoiador`, `Bairro`, `Engajamento`

---

### 4. AGENDA E DEMANDAS

#### 4.1.1 Compromissos (Agenda)

**Rota:** `/agenda`  
**Controller:** `AgendaController`  
**Views:** `agenda/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

**O que faz:**
- CRUD de compromissos da agenda diária
- Campos: Horário, Nome, Telefone, Descrição, Data, Status (agendado, confirmado, cancelado, realizado), Observações
- Filtro por data

**Diferença:**
- **Agenda** = compromissos do dia a dia (atendimentos rápidos)
- **Encontros** = reuniões/eventos com entidades
- **Tarefas** = tarefas com prazo

---

#### 4.1.2 Relatório de Agenda

**Rota:** `/agenda/relatorio`  
**Controller:** `AgendaController::relatorio`  
**Views:** `agenda/relatorio.blade.php`

**O que faz:**
- Relatório por período (data_inicio, data_fim)
- Totais por status: agendado, confirmado, realizado, cancelado

---

#### 4.2.1 Gestão de Ações (Grupo de Ações)

**Rota:** `/grupo-acoes`  
**Controller:** `GrupoAcaoController`  
**Views:** `grupo-acoes/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

**O que faz:**
- CRUD de grupos de ações setoriais
- Categorias: Saúde, Educação, SOMAR, SANEMAR, Bem-Estar Animal, Assistência Social, Emprego
- Subcategorias variam por categoria
- Campos variam por categoria (ex.: consulta/exame, datas, tipo bem-estar, tipo assistência, tipo emprego)

---

#### 4.3.1 Gestão da Equipe

**Rota:** `/equipe-gabinete`  
**Controller:** `EquipeGabineteController`  
**Views:** `equipe-gabinete/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

**O que faz:**
- CRUD de membros da equipe do gabinete
- Campos: Nome, Telefone, Função, Data de Admissão, Salário, Status (ativo, inativo, demitido), Observações

---

### 5. GESTÃO INTERNA E TAREFAS

#### 5.1.1 Gestão de Tarefas

**Rota:** `/tarefas`  
**Controller:** `TarefaController`  
**Views:** `tarefas/index.blade.php`

**O que faz:**
- CRUD de tarefas
- Campos: Apoiador (opcional), Título, Descrição, Prioridade (baixa, média, alta, urgente), Status (pendente, em_andamento, concluída, cancelada), Datas (limite, início, conclusão), Observações, Responsável (user_id)

**Relacionamentos:**
- Vinculado a `Apoiador` e `User`
- Aparece no `Calendario` e no `Kanban`

---

#### 5.1.2 Solicitações

**Rota:** `/solicitacoes`  
**Controller:** `SolicitacaoController`  
**Views:** `solicitacoes/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD de solicitações
- Campos: Apoiador, Tipo (documento, informação, ajuda, orientação, outro), Título, Descrição, Prioridade, Data Limite, Status

**Relacionamentos:**
- Vinculado a `Apoiador` e `User`
- Pode ser `Processo` subtipo "solicitação"

---

#### 5.1.3 Reclamações

**Rota:** `/reclamacoes`  
**Controller:** `ReclamacaoController`  
**Views:** `reclamacoes/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `relatorio.blade.php`

##### **Página: Lista de Reclamações** (`reclamacoes.index`)

**O que exibe:**
- Filtros: Status, Prioridade, Período, Busca
- Tabela: ID, Título, Apoiador, Status, Prioridade, Data, Pontuação (barra de progresso), Ações
- Cards de estatísticas: Total, Pendentes, Resolvidas, Pontuação Média

**Botões e Ações:**
- **"Relatório"** → `reclamacoes.relatorio`
- **"Nova Reclamação"** → `reclamacoes.create`
- **Visualizar** → `reclamacoes.show`
- **Editar** → `reclamacoes.edit`
- **Excluir** → `reclamacoes.destroy`

**Ações especiais:**
- `updateStatus` (PATCH) → Atualiza status (gera `ReclamacaoStatusLog`)

**Onde salva:**
- Tabela `reclamacoes`
- Histórico em `reclamacao_status_logs`

**Relacionamentos:**
- Vinculado a `Apoiador` e `Bairro`
- Consumido por `InteracaoController`
- Pode ser `Processo` subtipo "reclamação"

---

#### 5.2.1 Prestação de Contas (Finanças)

**Rota:** `/financas`  
**Controller:** `FinancaController`  
**Views:** `financas/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**Status:** Estrutura criada, mas **lógica de negócio ainda não implementada** (valores zerados)

---

#### 5.2.2 Portais Públicos

**Rota:** `/portais`  
**Controller:** `PortalController`  
**Views:** `portais/index.blade.php`

**O que faz:**
- CRUD de portais públicos (links úteis)
- Campos: Título, URL, Categoria, Descrição, Ordem, Ícone, Status

**Ações especiais:**
- `toggleStatus` (PATCH) → Ativa/inativa portal

---

#### 5.2.3 Secretarias e Órgãos

**Rota:** `/secretarias`  
**Controller:** `SecretariaController`  
**Views:** `secretarias/index.blade.php`

**O que faz:**
- CRUD de secretarias/órgãos
- Campos: Nome, Categoria, URL, Telefone, Email, Descrição, Subórgão, Responsável, Endereço, Ordem, Status

---

### 6. ANÁLISES E RELATÓRIOS

#### 6.1 Relatórios Gerais

**Rota:** `/relatorios`  
**Controller:** `RelatorioController`  
**Views:** `relatorios/index.blade.php`

**O que faz:**
- Painel com estatísticas e links para relatórios específicos:
  - Apoiadores
  - Reclamações
  - Tarefas
  - Engajamento
  - Dashboard consolidado
- Exportação: PDF, Excel

---

#### 6.2 Relatórios Personalizados

**Rota:** `/relatorios-personalizados`  
**Controller:** `RelatorioPersonalizadoController`  
**Views:** `relatorios-personalizados/index.blade.php`

**O que faz:**
- Tela de relatórios com filtros avançados:
  - Fontes: processos, projetos, apoiadores, reclamações, impedimentos, obras, entregas, solicitações
  - Período, Bairros, Apoiadores, Status, Fases
  - Tipo de saída: Preview, PDF, Excel, Gráfico
- Usa serviços: `GeradorDeRelatorioService`, `ExportadorExcelService`, `GeradorPDFService`

---

### 7. DASHBOARDS

#### 7.1 Dashboard Principal

**Rota:** `/dashboard`  
**Controller:** `DashboardController::index`  
**Views:** `dashboard/index.blade.php`, `vereador.blade.php`, `assessor.blade.php`, `coordenador.blade.php`

**O que faz:**
- Redireciona conforme perfil do usuário:
  - **Vereador:** Engajamento, metas por bairro, obras, reclamações
  - **Assessor:** Tarefas, interações, apoiadores
  - **Coordenador:** Reclamações, impedimentos, obras, registros
  - **Outros:** Visão padrão com totais gerais

---

#### 7.2 Análise de Dados

**Rota:** `/dashboard/analise`  
**Controller:** `DashboardController::analise`  
**Views:** `dashboard/analise.blade.php`

**O que faz:**
- Estatísticas agregadas
- Gráficos: Apoiadores por bairro, Reclamações por status, Obras por status

---

#### 7.3 Kanban

**Rota:** `/dashboard/kanban`  
**Controller:** `DashboardController::kanban`  
**Views:** `dashboard/kanban.blade.php`

**O que faz:**
- Estatísticas de tarefas, processos e obras
- Tarefas e Processos organizados em colunas por status (pendente, em andamento, concluído)

**Observação:** Existe também `KanbanController` com rotas próprias (`/kanban`), mas o menu usa o dashboard.

---

### 8. SISTEMA

#### 8.1 Configurações

**Rota:** `/configuracoes`  
**Controller:** `ConfiguracaoController`  
**Views:** `configuracoes/index.blade.php`, `cache.blade.php`, `logs.blade.php`

**O que faz:**
- Edita configurações do sistema (nome, descrição, email, telefone, endereço, timezone, locale, debug, manutenção, limite de upload, backup automático, notificações)
- Salva em cache (`config.*`)
- Gestão de cache: limpar cache
- Visualização de logs: lista arquivos em `storage/logs`, download de log

---

#### 8.2 Área Administrativa (Layout)

**Rota:** `/area-administrativa`  
**Controller:** `LayoutConfigController`  
**Views:** `layout-configs/edit.blade.php`, `index.blade.php`

**O que faz:**
- Configura layout: Footer (descrição, copyright), Contato (email, telefone, endereço), Links (sobre, ajuda, documentação, privacidade, termos, cookies), Redes Sociais (Facebook, Instagram, WhatsApp, TikTok, YouTube, Twitter)
- Persiste em `LayoutConfig` (grupos: footer, navbar, social, contact, links)

**Relacionamentos:**
- Usado em `footer.blade.php`, `accessibility-navbar.blade.php`

---

#### 8.3 Backup

**Rota:** `/backup`  
**Controller:** `BackupController`  
**Views:** `backup/index.blade.php`

**O que faz:**
- Lista backups disponíveis (arquivos em `storage/backups`)
- **Criar backup:** Gera backup do SQLite (`.dump`) e opcionalmente ZIP dos uploads (`app/public`)
- **Restaurar backup:** Restaura banco a partir de arquivo `.sql`

---

#### 8.4 Usuários

**Rota:** `/usuarios`  
**Controller:** `UsuarioController`  
**Views:** `usuarios/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`

**O que faz:**
- CRUD de usuários do sistema
- Campos: Nome, Email, Senha, Role (vereador, assessor, coordenador), Cargo, Ativo
- Define acesso e perfil (dashboard por role)

---

## FLUXOS E RELACIONAMENTOS

### Fluxo Principal: Apoiador → Interações → Ações

1. **Cadastro de Apoiador** (`apoiadores.create`)
   - Salva em `apoiadores`
   - Upload de documentos → `documentos`

2. **Registro de Interações**
   - **Engajamento** (`engajamentos.create`) → Salva em `engajamentos`
   - **Registro/Atividade** (`registros.create`) → Salva em `registros`
   - **Reclamação** (`reclamacoes.create`) → Salva em `reclamacoes` + `reclamacao_status_logs`

3. **Visualização CRM** (`interacoes.index`)
   - Agrega dados de: `engajamentos`, `registros`, `reclamacoes`, `tarefas`, `obras`
   - Timeline unificada (`interacoes.show`)

4. **Criação de Ações**
   - **Tarefa** (`tarefas.create`) → Salva em `tarefas`
   - **Obra** (`obras.create`) → Salva em `obras`
   - **Solicitação** (`solicitacoes.create`) → Salva em `solicitacoes`
   - **Entrega** (`entregas.create`) → Salva em `entregas`
   - **Processo** (`processos.create`) → Salva em `processos` (unifica os acima)

### Fluxo: Entidade → Encontros → Calendário

1. **Cadastro de Entidade** (`entidades.create`)
   - Salva em `entidades`

2. **Cadastro de Contatos** (`contatos-entidades.create`)
   - Salva em `contatos_entidades`
   - Vinculado a `entidades`

3. **Registro de Encontro** (`encontros.create`)
   - Salva em `encontros`
   - Vinculado a `entidades` e `users`

4. **Visualização no Calendário** (`calendario.index`)
   - Agrega `encontros` e `tarefas` (com data limite)

### Fluxo: Território → Análise

1. **Cadastro de Bairro** (`bairros.create`)
   - Salva em `bairros`

2. **Apoiadores vinculados a Bairros**
   - `apoiadores.bairro_id` → `bairros.id`

3. **Análise por Território** (`territorio.analise`)
   - Agrega: `apoiadores`, `bairros`, `engajamentos`
   - Calcula estatísticas por bairro

### Fluxo: Processos Unificados

1. **Criação de Processo** (`processos.create`)
   - Escolhe subtipo: obra, impedimento, reclamação, solicitação, entrega
   - Salva em `processos`

2. **Gestão de Fases**
   - Fases: Proposto → Analisado → Aprovado → Em Execução → Finalizado
   - `avancarFase` (POST) → Atualiza fase + adiciona comentário

3. **Comentários e Anexos**
   - `addComentario` (POST) → Adiciona comentário
   - Upload de anexos → `storage`

### Fluxo: Agenda e Demandas

1. **Agenda Diária** (`agenda.create`)
   - Compromissos do dia a dia
   - Salva em `agendas`

2. **Grupos de Ações** (`grupo-acoes.create`)
   - Ações setoriais (saúde, educação, etc.)
   - Salva em `grupo_acoes`

3. **Equipe do Gabinete** (`equipe-gabinete.create`)
   - Membros da equipe
   - Salva em `equipe_gabinete`

---

## BOTÕES E AÇÕES POR PÁGINA

### Padrão de Botões

**Botões de Ação Primária:**
- **"Novo [Item]"** → Cria novo registro (botão azul/primary)
- **"Salvar"** → Salva formulário (botão azul/primary)
- **"Editar"** → Edita registro (botão amarelo/warning)
- **"Excluir"** → Exclui registro (botão vermelho/danger, com confirmação)

**Botões de Navegação:**
- **"Voltar"** → Volta para lista (botão cinza/secondary)
- **"Visualizar"** → Ver detalhes (ícone de olho)
- **"Relatório"** → Acessa relatório (botão info)

**Botões de Ação Especial:**
- **"Avançar Fase"** → Avança fase do processo (botão verde/success)
- **"Download"** → Baixa arquivo/documento
- **"Toggle Status"** → Alterna status (ativo/inativo)

### Padrão de Ícones

- `fa-plus` → Criar/Adicionar
- `fa-eye` → Visualizar
- `fa-edit` → Editar
- `fa-trash` → Excluir
- `fa-download` → Download
- `fa-chart-bar` → Relatório
- `fa-clock` → Timeline
- `fa-forward` → Avançar
- `fa-arrow-left` → Voltar

---

## ONDE OS DADOS SÃO SALVOS

### Tabelas Principais

| Tabela | Onde é Criado | Onde é Usado |
|--------|---------------|--------------|
| `apoiadores` | `ApoiadorController::store` | Todas as views relacionadas |
| `documentos` | `ApoiadorController::store` | `apoiadores.show`, download |
| `engajamentos` | `EngajamentoController::store` | `interacoes.*`, `apoiadores.show` |
| `registros` | `RegistroController::store` | `interacoes.*` |
| `reclamacoes` | `ReclamacaoController::store` | `reclamacoes.*`, `interacoes.*`, `apoiadores.show` |
| `reclamacao_status_logs` | `ReclamacaoController::updateStatus` | `reclamacoes.show` (histórico) |
| `tarefas` | `TarefaController::store` | `tarefas.*`, `calendario`, `kanban`, `interacoes.*` |
| `obras` | `ObraController::store` | `obras.*`, `processos.*`, `interacoes.*` |
| `impedimentos` | `ImpedimentoController::store` | `impedimentos.*`, `processos.*` |
| `solicitacoes` | `SolicitacaoController::store` | `solicitacoes.*`, `processos.*` |
| `entregas` | `EntregaController::store` | `entregas.*`, `processos.*` |
| `processos` | `ProcessoController::store` | `processos.*` (unifica os acima) |
| `entidades` | `EntidadeController::store` | `entidades.*`, `encontros.*` |
| `contatos_entidades` | `ContatoEntidadeController::store` | `contatos-entidades.*` |
| `encontros` | `EncontroController::store` | `encontros.*`, `calendario` |
| `bairros` | `BairroController::store` | `bairros.*`, `apoiadores`, `reclamacoes`, `territorio` |
| `agendas` | `AgendaController::store` | `agenda.*` |
| `grupo_acoes` | `GrupoAcaoController::store` | `grupo-acoes.*` |
| `equipe_gabinete` | `EquipeGabineteController::store` | `equipe-gabinete.*` |
| `users` | `UsuarioController::store` | `usuarios.*`, autenticação |
| `layout_configs` | `LayoutConfigController::update` | `footer`, `accessibility-navbar` |

### Armazenamento de Arquivos

- **Documentos de Apoiadores:** `storage/app/public/documentos/`
- **Anexos de Encontros:** `storage/app/public/encontros/`
- **Anexos de Processos:** `storage/app/public/processos/`
- **Backups:** `storage/backups/`
- **Logs:** `storage/logs/`

---

## DIAGRAMA DE NAVEGAÇÃO

### Navegação Principal

```
DASHBOARD (index)
├── Dashboard Vereador (vereador.blade.php)
├── Dashboard Assessor (assessor.blade.php)
├── Dashboard Coordenador (coordenador.blade.php)
└── Dashboard Default (index.blade.php)

GESTÃO DE PESSOAS
├── Apoiadores
│   ├── Lista (index)
│   ├── Criar (create)
│   ├── Visualizar (show) → Editar (edit)
│   └── Excluir (destroy)
├── Interações (CRM)
│   ├── Lista (index)
│   ├── Timeline do Apoiador (show)
│   ├── Timeline Global (timeline)
│   └── Relatório (relatorio)
├── Entidades
│   └── CRUD completo
├── Contatos de Entidades
│   └── CRUD completo
├── Engajamentos
│   └── CRUD completo
└── Comunicação
    ├── Gerar Mensagem
    └── Enviar Mensagem

LEGISLAÇÃO E PROJETOS
├── Processos (Unificado)
│   ├── Lista (index) → Filtros → Cards
│   ├── Criar (create)
│   ├── Visualizar (show)
│   ├── Editar (edit)
│   ├── Avançar Fase (avancarFase) → Modal
│   ├── Adicionar Comentário (addComentario)
│   └── Relatório (relatorio)
├── Obras
│   └── CRUD completo
├── Impedimentos
│   └── CRUD completo
├── Entregas
│   └── CRUD completo
├── Projetos de Lei
│   └── CRUD (estrutura criada)
├── Leis
│   └── CRUD (estrutura criada)
├── Encontros
│   └── CRUD completo
└── Calendário
    └── Visualização (agrega Encontros + Tarefas)

TERRITÓRIO
├── Bairros
│   └── CRUD completo
└── Análise por Território
    └── Análise com filtros

AGENDA E DEMANDAS
├── Agenda
│   ├── CRUD completo
│   └── Relatório
├── Grupos de Ações
│   ├── CRUD completo
│   └── Relatório
└── Equipe do Gabinete
    ├── CRUD completo
    └── Relatório

GESTÃO INTERNA
├── Tarefas
│   └── CRUD completo
├── Solicitações
│   └── CRUD completo
├── Reclamações
│   ├── CRUD completo
│   ├── Atualizar Status (updateStatus)
│   └── Relatório
├── Finanças
│   └── CRUD (estrutura criada)
├── Portais
│   └── CRUD completo
└── Secretarias
    └── CRUD completo

ANÁLISES E RELATÓRIOS
├── Relatórios Gerais
│   ├── Apoiadores
│   ├── Reclamações
│   ├── Tarefas
│   ├── Engajamento
│   └── Exportação (PDF/Excel)
└── Relatórios Personalizados
    ├── Filtros avançados
    ├── Preview
    ├── PDF
    ├── Excel
    └── Gráficos

DASHBOARDS
├── Análise de Dados
│   └── Gráficos e estatísticas
└── Kanban
    └── Tarefas e Processos por status

SISTEMA
├── Configurações
│   ├── Editar configurações
│   ├── Gestão de cache
│   └── Visualização de logs
├── Área Administrativa
│   └── Configuração de layout
├── Backup
│   ├── Criar backup
│   └── Restaurar backup
└── Usuários
    └── CRUD completo
```

---

## RESUMO DE RELACIONAMENTOS ENTRE VIEWS

### Apoiador como Centro

```
Apoiador
├── Documentos (anexos)
├── Reclamações → ReclamaçãoStatusLog (histórico)
├── Engajamentos
├── Registros (atividades)
├── Tarefas
├── Obras
├── Solicitações
├── Entregas
└── Interações (CRM) → Agrega todos os acima
```

### Processo como Unificador

```
Processo (subtipo)
├── Obra
├── Impedimento
├── Reclamação
├── Solicitação
└── Entrega
```

### Entidade como Centro

```
Entidade
├── Contatos de Entidades
└── Encontros → Calendário
```

### Território como Agregador

```
Bairro
├── Apoiadores
├── Reclamações
└── Entidades
    └── Análise por Território (agrega tudo)
```

### Calendário como Visualizador

```
Calendário
├── Encontros (com entidade)
└── Tarefas (com data limite)
```

---

## OBSERVAÇÕES IMPORTANTES

### Módulos com Estrutura Criada mas Não Implementada

1. **Projetos de Lei** - Views e rotas existem, mas persistência não implementada
2. **Leis** - Views e rotas existem, mas persistência não implementada
3. **Finanças** - Views existem, mas lógica de negócio não implementada (valores zerados)

### Duplicidades Conceituais

1. **Processos vs. Módulos Específicos**
   - `Processos` unifica obras, impedimentos, reclamações, solicitações e entregas
   - Mas esses módulos também existem separados no menu
   - Decisão necessária: qual é o fluxo principal?

2. **Agenda vs. Encontros vs. Calendário**
   - **Agenda** = compromissos diários
   - **Encontros** = reuniões com entidades
   - **Calendário** = visualização unificada
   - Nomes e usos estão alinhados, mas pode gerar confusão

3. **Interações vs. Engajamentos vs. Comunicação**
   - **Interações** = CRM que consome engajamentos
   - **Comunicação** = gerar/enviar mensagens
   - **Engajamentos** = registrar interações já realizadas
   - Fluxo está claro, mas pode ser simplificado

### Rotas que Não Estão no Menu

- `registros.*` - Usado indiretamente via Interações
- `mapeamento.*` - Mapeamento eleitoral (mapa, bairro, metas, relatório)
- `distritos.*` - Distritos de Maricá
- `projetos.*` - Projetos e ações (modelo diferente de Processo)
- `kanban.*` - Kanban standalone (diferente do dashboard.kanban)
- `dashboard.solicitacoes`, `dashboard.reclamacoes` - Dashboards específicos

---

## CONCLUSÃO

Este documento mapeia **todas as views, funções, menus, fluxos e relacionamentos** do projeto ALERT. Use este documento como referência para:

- Entender a estrutura completa do sistema
- Mapear fluxos de navegação
- Identificar onde os dados são salvos
- Compreender relacionamentos entre módulos
- Planejar melhorias e simplificações
- Documentar para novos desenvolvedores

**Última atualização:** 24 de Janeiro de 2026
