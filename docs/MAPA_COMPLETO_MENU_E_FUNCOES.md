# Mapa Completo do Menu ALERT — Funções e Fluxos

Documento de referência para organizar o fluxo do sistema. Todas as rotas, controllers e funções que compõem o menu lateral (sidebar), com descrição detalhada do que cada uma faz.

---

## Índice

1. [Gestão de Pessoas e Comunidade](#1-gestão-de-pessoas-e-comunidade)
2. [Legislação e Projetos](#2-legislação-e-projetos)
3. [Território](#3-território)
4. [Agenda e Demandas](#4-agenda-e-demandas)
5. [Gestão Interna e Tarefas](#5-gestão-interna-e-tarefas)
6. [Análises e Relatórios](#6-análises-e-relatórios)
7. [Dashboards](#7-dashboards)
8. [Sistema](#8-sistema)

---

## 1. GESTÃO DE PESSOAS E COMUNIDADE

### 1.1 Apoiadores e Contatos

#### 1.1.1 Gestão de Apoiadores
- **Menu:** Gestão de Apoiadores  
- **Rota:** `apoiadores.index` → `/apoiadores`  
- **Controller:** `ApoiadorController`

**O que faz:**
- **index:** Lista apoiadores paginados (15 por página) com documentos. São os cidadãos/eleitores cadastrados que apoiam a mandato.
- **create/store:** Cadastro de apoiador com nome, email, telefone, endereço, bairro, cidade, estado, CEP, data de nascimento e anexos (PDF, DOC, imagens).
- **show:** Detalhes do apoiador + documentos, reclamações e engajamentos.
- **edit/update:** Edição dos dados do apoiador.
- **destroy:** Exclusão do apoiador.
- **downloadDocumento:** Download de documento anexado ao apoiador.

**Dados principais:** `Apoiador` (nome, email, telefone, endereço, bairro_id, ativo, etc.). Relaciona com `Documento`, `Reclamacao`, `Engajamento`, `Registro`, `Tarefa`, `Obra`, `Solicitacao`, `Entrega`.

---

#### 1.1.2 Gestão de Contatos Gerais (CRM / Interações)
- **Menu:** Gestão de Contatos Gerais  
- **Rota:** `interacoes.index` → `/interacoes`  
- **Controller:** `InteracaoController`

**O que faz:**
- **index:** Lista apoiadores com estatísticas consolidadas (total de interações, mensagens, atividades, reclamações, tarefas, obras). Visão **CRM político** unificada.
- **show(apoiador):** Perfil do apoiador com **timeline unificada** de engajamentos, registros (atividades), reclamações, tarefas e obras, ordenada por data. Exibe totais e última interação.
- **timeline:** Timeline global de todas as interações de todos os apoiadores (engajamentos + registros + reclamações + tarefas + obras), paginada.
- **relatorio:** Relatório agregado: totais, média de interações por apoiador, apoiadores mais ativos, tipos de interação.

**Observação:** Unifica dados de **Comunicação**, **Engajamento** e **Registros** (atividades) por apoiador. Não cria registros diretamente; consome `Engajamento`, `Registro`, `Reclamacao`, `Tarefa`, `Obra`.

---

### 1.2 Entidades e Associações

#### 1.2.1 Gestão de Entidades
- **Menu:** Gestão de Entidades  
- **Rota:** `entidades.index` → `/entidades`  
- **Controller:** `EntidadeController`

**O que faz:**
- **index:** Lista entidades (associações, empresas, órgãos, ONGs, etc.) paginadas, com estatísticas (total, ativas, parceiros estratégicos).
- **create/store:** Cadastro de entidade: nome, tipo (associação, empresa, órgão público, ONG, sindicato, cooperativa, fundação), CNPJ, endereço, bairro, cidade, estado, CEP, telefone, email, site, responsável, status (ativo/inativo/pendente), área de atuação, parceiro estratégico.
- **show/edit/update/destroy:** CRUD completo de entidades.

**Dados principais:** `Entidade`. Usado em **Encontros** e **Contatos de Entidades**.

---

#### 1.2.2 Contatos de Entidades
- **Menu:** Contatos de Entidades  
- **Rota:** `contatos-entidades.index` → `/contatos-entidades`  
- **Controller:** `ContatoEntidadeController`

**O que faz:**
- **index:** Lista contatos vinculados a entidades (nome, cargo, departamento, telefone, celular, email, WhatsApp, LinkedIn, observações, contato principal, ativo).
- **create/store:** Cadastro de contato associado a uma entidade. Se for “contato principal”, desmarca os demais da mesma entidade.
- **show/edit/update/destroy:** CRUD de contatos.
- **porEntidade(entidade):** Lista contatos de uma entidade específica (rota auxiliar).
- **togglePrincipal / toggleAtivo:** Alterna contato principal ou ativo via PATCH.

**Dados principais:** `ContatoEntidade` → `Entidade`.

---

### 1.3 Engajamento e Comunicação

#### 1.3.1 Gestão de Engajamentos
- **Menu:** Gestão de Engajamentos  
- **Rota:** `engajamentos.index` → `/engajamentos`  
- **Controller:** `EngajamentoController`

**O que faz:**
- **index:** Lista engajamentos (interações com apoiadores) por data, com estatísticas: total, positivos, média de tempo de resposta, engajamentos no mês.
- **create/store:** Registro de engajamento: apoiador, rede social (WhatsApp, Facebook, Instagram), tipo de interação, conteúdo, tempo de resposta (min), devolutiva, sentimento (Positivo/Neutro/Negativo), data.
- **show:** Detalhes do engajamento + outros engajamentos do mesmo apoiador.
- **edit/update/destroy:** CRUD de engajamentos.
- **relatorio:** Relatório de engajamentos (métricas agregadas).
- **porApoiador(apoiador):** Engajamentos de um apoiador específico.

**Dados principais:** `Engajamento` → `Apoiador`. Usado na **Gestão de Contatos Gerais** (Interações) e em análises de engajamento.

---

#### 1.3.2 Comunicação
- **Menu:** Comunicação  
- **Rota:** `comunicacao.index` → `/comunicacao`  
- **Controller:** `ComunicacaoController`

**O que faz:**
- **index:** Tela de comunicação com apoiadores ativos. Base para envio e geração de mensagens.
- **gerarMensagem (POST):** Gera mensagem personalizada (feriado, clima, curiosidade, personalizada) para um apoiador, com tom (formal, amigável, etc.) e objetivo (informar, persuadir, agradecer, convite). Usa lógica de IA (simulada ou integrada).
- **enviarMensagem (POST):** Envio de mensagem ao apoiador por canal (WhatsApp, email, SMS). Integração com APIs externas prevista.
- **relatorio:** Relatório de comunicação.
- **templateMensagens:** Telas de templates (feriado, clima, curiosidade, personalizada).

**Dados principais:** Consome `Apoiador`. Focado em **ação de comunicação** (gerar/enviar), não em armazenar histórico de mensagens (isso pode vir de engajamentos ou outro módulo).

---

## 2. LEGISLAÇÃO E PROJETOS

### 2.1 Ações e Projetos

#### 2.1.1 Gestão de Processos (Unificado)
- **Menu:** Gestão de Processos  
- **Rota:** `processos.index` → `/processos`  
- **Controller:** `ProcessoController`

**O que faz:**
- **index:** Lista **processos unificados** com filtros por subtipo (obra, impedimento, reclamação, solicitação, entrega), status, fase, bairro e busca. Exibe estatísticas por subtipo e status.
- **create/store:** Criação de processo (subtipo, título, descrição, status, fase, bairro, responsável, apoiador, prioridade, etc.).
- **show/edit/update/destroy:** CRUD de processos.
- **updateStatus (PATCH):** Atualiza status do processo.
- **addComentario (POST):** Adiciona comentário ao processo.
- **avancarFase (POST):** Avança fase (proposto → analisado → aprovado → em execução → finalizado).
- **json:** Retorno em JSON do processo (para integrações).
- **relatorio:** Relatório de processos.

**Observação:** **Processo** é o modelo unificado que abrange obras, impedimentos, reclamações, solicitações e entregas. Os módulos específicos (Obras, Impedimentos, Entregas, etc.) coexistem no menu; Processes centraliza a visão.

---

#### 2.1.2 Gestão de Obras
- **Menu:** Gestão de Obras  
- **Rota:** `obras.index` → `/obras`  
- **Controller:** `ObraController`

**O que faz:**
- **index:** Lista obras com apoiador, status (prevista, em_andamento, pausada, concluída), categorias (infraestrutura, saúde, educação, transporte, segurança, outros) e progresso geral.
- **create/store:** Cadastro de obra: título, apoiador, categoria, descrição, status, datas (início, previsão conclusão, conclusão), orçamento, percentual de conclusão, local, observações.
- **show/edit/update/destroy:** CRUD de obras.
- **relatorio:** Relatório de obras.

**Dados principais:** `Obra` → `Apoiador`. Pode ser representada também como **Processo** subtipo “obra”.

---

#### 2.1.3 Impedimentos
- **Menu:** Impedimentos  
- **Rota:** `impedimentos.index` → `/impedimentos`  
- **Controller:** `ImpedimentoController`

**O que faz:**
- **index:** Lista impedimentos (bloqueios para obras/ ações) por tipo (infraestrutura, licenciamento, recursos, outros), status (ativo, pendente, resolvido) e estatísticas.
- **create/store:** Cadastro: título, apoiador, tipo, descrição, prioridade, status, datas, impacto (baixo a muito alto), observações.
- **show/edit/update/destroy:** CRUD de impedimentos.
- **relatorio:** Relatório de impedimentos.

**Dados principais:** `Impedimento` → `Apoiador`. Pode ser **Processo** subtipo “impedimento”.

---

#### 2.1.4 Entregas
- **Menu:** Entregas  
- **Rota:** `entregas.index` → `/entregas`  
- **Controller:** `EntregaController`

**O que faz:**
- **index:** Lista entregas (eventos, obras, serviços, documentos, etc.) com estatísticas (total, realizadas, pendentes, canceladas).
- **create/store:** Cadastro: apoiador, tipo, título, descrição, data, local, status (pendente, em_andamento, realizada, cancelada), impacto, observações. Associa `user_id` ao responsável.
- **show/edit/update/destroy:** CRUD de entregas.

**Dados principais:** `Entrega` → `Apoiador`, `User`. Pode ser **Processo** subtipo “entrega”.

---

### 2.2 Monitoramento Legislativo

#### 2.2.1 Projetos de Lei
- **Menu:** Projetos de Lei  
- **Rota:** `projetos-lei.index` → `/projetos-lei`  
- **Controller:** `ProjetoLeiController`

**O que faz:**
- **index/create/show/edit:** Views existentes para listagem, criação, visualização e edição.
- **store/update/destroy:** Redirecionam com mensagem de sucesso; **lógica de persistência ainda não implementada** (estrutura preparada).

**Objetivo:** Monitorar e cadastrar projetos de lei em tramitação.

---

#### 2.2.2 Base de Dados de Leis
- **Menu:** Base de Dados de Leis  
- **Rota:** `leis.index` → `/leis`  
- **Controller:** `LeiController`

**O que faz:**
- **index/create/show/edit:** Views para leis.
- **store/update/destroy:** Redirecionam; **lógica de persistência ainda não implementada**.

**Objetivo:** Base de leis aprovadas/vigentes para consulta.

---

### 2.3 Eventos e Pautas

#### 2.3.1 Encontros e Reuniões
- **Menu:** Encontros e Reuniões  
- **Rota:** `encontros.index` → `/encontros`  
- **Controller:** `EncontroController`

**O que faz:**
- **index:** Lista encontros com entidade e usuário, ordenados por data.
- **create/store:** Cadastro de encontro: entidade, título, descrição, data, hora início/fim, local, tipo (reunião, evento, visita, parceria, apresentação), status (agendado, realizado, cancelado, adiado), resultados, próximos passos, participantes, anexos.
- **show/edit/update/destroy:** CRUD de encontros.
- **porEntidade(entidade):** Encontros de uma entidade.
- **downloadAnexo / removerAnexo:** Gestão de anexos do encontro.

**Dados principais:** `Encontro` → `Entidade`, `User`. Usado no **Calendário de Eventos**.

---

#### 2.3.2 Calendário de Eventos
- **Menu:** Calendário de Eventos  
- **Rota:** `calendario.index` → `/calendario`  
- **Controller:** `CalendarioController`

**O que faz:**
- **index:** Exibe calendário agregando **Encontros** (com entidade) e **Tarefas** (com data limite) em janela de ±30 a +90 dias. Views para exibição em calendário.
- **eventos (API):** Retorna JSON para FullCalendar (ou similar): encontros e tarefas com cores por tipo/prioridade, para renderização no front.

**Dados principais:** `Encontro`, `Tarefa`. Não cria registros; apenas consome e exibe.

---

## 3. TERRITÓRIO

#### 3.1 Mapeamento de Distritos (Bairros)
- **Menu:** Mapeamento de Distritos  
- **Rota:** `bairros.index` → `/bairros`  
- **Controller:** `BairroController`

**O que faz:**
- **index:** Lista bairros (distritos) paginados.
- **create/store:** Cadastro de bairro: nome, distrito_id, descrição, ativo.
- **show:** Detalhes do bairro + distrito, apoiadores, reclamações e estatísticas (totais, pendentes, resolvidas).
- **edit/update/destroy:** CRUD. **destroy** verifica se há apoiadores ou reclamações antes de excluir.

**Dados principais:** `Bairro` → `Distrito`. Usado em **Apoiador**, **Reclamacao**, **Entidade**, **Território**, etc.

---

#### 3.2 Análise por Território
- **Menu:** Análise por Território  
- **Rota:** `territorio.analise` → `/territorio/analise`  
- **Controller:** `TerritorioController`

**O que faz:**
- **analise:** Análise territorial com filtros por bairro, status (ativo/inativo) e período. Calcula:
  - Estatísticas gerais (total apoiadores, total bairros, taxa de engajamento, metas alcançadas).
  - Dados por bairro: apoiadores, taxa de engajamento, última interação, status.
- Usa `Apoiador`, `Bairro`, `Engajamento`. **index/create/show/edit/store/update/destroy** existem como estrutura, mas a rota do menu é apenas `territorio.analise`.

**Objetivo:** Visão geográfica e de engajamento por território para planejamento e metas.

---

## 4. AGENDA E DEMANDAS

### 4.1 Agenda Diária

#### 4.1.1 Compromissos (Agenda)
- **Menu:** Compromissos  
- **Rota:** `agenda.index` → `/agenda`  
- **Controller:** `AgendaController`

**O que faz:**
- **index:** Lista compromissos da **agenda diária** por data (filter `data`), ordenados por horário, paginados.
- **create/store:** Cadastro: horário, nome, telefone, descrição, data, status (agendado, confirmado, cancelado, realizado), observações.
- **show/edit/update/destroy:** CRUD de itens da agenda.
- **relatorio:** Relatório por período (data_inicio, data_fim) com totais por status (agendado, confirmado, realizado, cancelado).

**Dados principais:** `Agenda`. Foco em **compromissos do dia a dia** (atendimentos, reuniões rápidas), em geral distintos dos **Encontros** (com entidades) e das **Tarefas**.

---

#### 4.1.2 Relatório de Agenda
- **Menu:** Relatório de Agenda  
- **Rota:** `agenda.relatorio` → `/agenda/relatorio`  
- **Controller:** `AgendaController::relatorio`

**O que faz:** Mesma ação do relatório descrita acima; menu leva diretamente à tela de relatório da agenda.

---

### 4.2 Grupos de Ações

#### 4.2.1 Gestão de Ações (Grupo de Ações)
- **Menu:** Gestão de Ações  
- **Rota:** `grupo-acoes.index` → `/grupo-acoes`  
- **Controller:** `GrupoAcaoController`

**O que faz:**
- **index:** Lista “grupos de ações” com filtros por categoria, subcategoria e status. Categorias: Saúde, Educação, SOMAR, SANEMAR, Bem-Estar Animal, Assistência Social, Emprego. Subcategorias variam (ex.: Saúde → Brenda, Roberta, Érika, Rosângela; Emprego → PMM, ID).
- **create/store:** Cadastro com campos variados por categoria (ex.: consulta/exame, datas, tipo bem-estar, tipo assistência, tipo emprego, etc.).
- **show/edit/update/destroy:** CRUD de grupo de ações.
- **relatorio:** Relatório de ações por categoria/status.

**Dados principais:** `GrupoAcao`. Usado para **ações setoriais** do gabinete (saúde, educação, emprego, etc.).

---

#### 4.2.2 Relatório de Ações
- **Menu:** Relatório de Ações  
- **Rota:** `grupo-acoes.relatorio` → `/grupo-acoes/relatorio`  
- **Controller:** `GrupoAcaoController::relatorio`

**O que faz:** Acesso direto ao relatório de grupos de ações.

---

### 4.3 Equipe do Gabinete

#### 4.3.1 Gestão da Equipe
- **Menu:** Gestão da Equipe  
- **Rota:** `equipe-gabinete.index` → `/equipe-gabinete`  
- **Controller:** `EquipeGabineteController`

**O que faz:**
- **index:** Lista membros da equipe com filtros por função e status (ativo/inativo).
- **create/store:** Cadastro: nome, telefone, função, data de admissão, salário, status (ativo, inativo, demitido), observações.
- **show/edit/update/destroy:** CRUD de membros.
- **relatorio:** Estatísticas (total, ativos, inativos, demitidos, folha de pagamento).

**Dados principais:** `EquipeGabinete`.

---

#### 4.3.2 Relatório da Equipe
- **Menu:** Relatório da Equipe  
- **Rota:** `equipe-gabinete.relatorio` → `/equipe-gabinete/relatorio`  
- **Controller:** `EquipeGabineteController::relatorio`

**O que faz:** Acesso direto ao relatório da equipe do gabinete.

---

## 5. GESTÃO INTERNA E TAREFAS

### 5.1 Tarefas e Processos

#### 5.1.1 Gestão de Tarefas
- **Menu:** Gestão de Tarefas  
- **Rota:** `tarefas.index` → `/tarefas`  
- **Controller:** `TarefaController`

**O que faz:**
- **index:** Lista tarefas com apoiador e usuário responsável, estatísticas (total, pendentes, em andamento, concluídas, atrasadas).
- **create/store:** Cadastro: apoiador (opcional), título, descrição, prioridade (baixa, média, alta, urgente), status (pendente, em_andamento, concluída, cancelada), datas (limite, início, conclusão), observações. Associa `user_id`.
- **show/edit/update/destroy:** CRUD de tarefas.
- **lista:** Rota adicional para listagem (se usada em algum fluxo).

**Dados principais:** `Tarefa` → `Apoiador`, `User`. Aparece no **Calendário** e no **Kanban** do dashboard.

---

#### 5.1.2 Solicitações
- **Menu:** Solicitações  
- **Rota:** `solicitacoes.index` → `/solicitacoes`  
- **Controller:** `SolicitacaoController`

**O que faz:**
- **index:** Lista solicitações (documento, informação, ajuda, orientação, outro) com apoiador e usuário, estatísticas por status.
- **create/store:** Cadastro: apoiador, tipo, título, descrição, prioridade, data limite, status.
- **show/edit/update/destroy:** CRUD de solicitações.

**Dados principais:** `Solicitacao` → `Apoiador`, `User`. Pode ser **Processo** subtipo “solicitação”.

---

#### 5.1.3 Reclamações
- **Menu:** Reclamações  
- **Rota:** `reclamacoes.index` → `/reclamacoes`  
- **Controller:** `ReclamacaoController`

**O que faz:**
- **index:** Lista reclamações com apoiador, totais, pendentes (Aberto), resolvidas (Feito), média de pontuação.
- **create/store:** Cadastro: apoiador, título, descrição, status (Aberto, Em Andamento, Feito, Impossível, Cancelado). Cria **ReclamacaoStatusLog** inicial.
- **show:** Detalhes + `statusLogs` (histórico de mudança de status).
- **edit/update:** Atualização; em mudança de status, gera novo **ReclamacaoStatusLog**.
- **updateStatus (PATCH):** Atualização direta de status.
- **relatorio:** Relatório de reclamações.
- **destroy:** Exclusão.

**Dados principais:** `Reclamacao` → `Apoiador`, `Bairro`; `ReclamacaoStatusLog`. Usado em **Interações** e pode ser **Processo** subtipo “reclamação”.

---

### 5.2 Finanças e Recursos

#### 5.2.1 Prestação de Contas (Finanças)
- **Menu:** Prestação de Contas  
- **Rota:** `financas.index` → `/financas`  
- **Controller:** `FinancaController`

**O que faz:**
- **index:** View com estrutura para receitas, despesas, saldo e período. **Valores atualmente zerados**; lógica de negócio ainda não implementada.
- **create/store, show, edit/update, destroy:** Views e redirecionamentos existentes; **persistência e regras não implementadas**.

**Objetivo:** Prestação de contas e controle financeiro do gabinete.

---

#### 5.2.2 Portais Públicos
- **Menu:** Portais Públicos  
- **Rota:** `portais.index` → `/portais`  
- **Controller:** `PortalController`

**O que faz:**
- **index:** Lista portais ativos por categoria (Prefeitura, Câmara, Saúde, Educação, Obras, etc.).
- **create/store:** Cadastro: título, URL, categoria, descrição, ordem, ícone.
- **show/edit/update/destroy:** CRUD de portais.
- **toggleStatus (PATCH):** Ativa/inativa portal.
- **porCategoria, dashboard:** Filtros e visão consolidada.

**Dados principais:** `Portal`. Catálogo de **links úteis** para o gabinete.

---

#### 5.2.3 Secretarias e Órgãos
- **Menu:** Secretarias e Órgãos  
- **Rota:** `secretarias.index` → `/secretarias`  
- **Controller:** `SecretariaController`

**O que faz:**
- **index:** Lista secretarias/órgãos ativos por categoria (Saúde, Educação, Obras, Assistência Social, etc.).
- **create/store:** Cadastro: nome, categoria, URL, telefone, email, descrição, subórgão, responsável, endereço, ordem.
- **show/edit/update/destroy:** CRUD de secretarias.
- **toggleStatus, porCategoria, dashboard, search:** Operações auxiliares.

**Dados principais:** `Secretaria`. **Cadastro de órgãos** para contato e encaminhamento.

---

## 6. ANÁLISES E RELATÓRIOS

#### 6.1 Relatórios Gerais
- **Menu:** Relatórios Gerais  
- **Rota:** `relatorios.index` → `/relatorios`  
- **Controller:** `RelatorioController`

**O que faz:**
- **index:** Painel com estatísticas (apoiadores, reclamações, tarefas) e links para relatórios específicos.
- **apoiadores:** Relatório de apoiadores (total, ativos, inativos, com reclamações, por gênero).
- **reclamacoes:** Relatório de reclamações (totais, status, prioridade).
- **tarefas:** Relatório de tarefas (status, prioridade, atrasos).
- **engajamento:** Relatório de engajamento (apoiadores, reclamações, registros, médias).
- **dashboard:** Visão consolidada para relatórios.
- **exportarPDF / exportarExcel:** Exportação por tipo.

**Dados principais:** `Apoiador`, `Reclamacao`, `Tarefa`, `Registro`, etc.

---

#### 6.2 Relatórios Personalizados
- **Menu:** Relatórios Personalizados  
- **Rota:** `relatorios-personalizados.index` → `/relatorios-personalizados`  
- **Controller:** `RelatorioPersonalizadoController`

**O que faz:**
- **index:** Tela de relatórios com filtros por **fontes** (processos, projetos, apoiadores, reclamações, impedimentos, obras, entregas, solicitações), período, bairros, apoiadores, status, fases. Escolha de **tipo de saída**: preview, PDF, Excel, gráfico.
- **gerar (POST):** Gera relatório conforme filtros; usa `GeradorDeRelatorioService`, `ExportadorExcelService`, `GeradorPDFService`. Retorna JSON (preview/gráfico) ou arquivo (PDF/Excel).
- **graficos, bairrosAutocomplete, estatisticasGerais, exportarExcel, exportarPDF:** Suporte a gráficos, autocomplete e exportações.

**Objetivo:** Relatórios **sob demanda** a partir de múltiplas fontes e filtros.

---

## 7. DASHBOARDS

#### 7.1 Análise de Dados
- **Menu:** Análise de Dados  
- **Rota:** `dashboard.analise` → `/dashboard/analise`  
- **Controller:** `DashboardController::analise`

**O que faz:**
- Agrega estatísticas (apoiadores, reclamações, tarefas, obras, registros).
- Prepara dados para gráficos: apoiadores por bairro, reclamações por status, obras por status.
- Renderiza view `dashboard.analise` com gráficos e indicadores.

---

#### 7.2 Kanban
- **Menu:** Kanban  
- **Rota:** `dashboard.kanban` → `/dashboard/kanban`  
- **Controller:** `DashboardController::kanban`

**O que faz:**
- Estatísticas de tarefas, processos e obras (totais, por status).
- **Tarefas** e **Processos** organizados em colunas por status (ex.: pendente, em andamento, concluído).
- View `dashboard.kanban` para exibição em quadro Kanban.

**Observação:** O menu usa **DashboardController::kanban**. Existe ainda `KanbanController` com rotas próprias (`/kanban`); o menu não as utiliza diretamente.

---

#### Dashboard principal (início)
- **Rota:** `dashboard` → `/dashboard`  
- **Controller:** `DashboardController::index`

**O que faz:**
- Redireciona conforme **perfil** do usuário:
  - **Vereador:** `dashboardVereador` — engajamento, metas por bairro, obras, reclamações.
  - **Assessor:** `dashboardAssessor` — tarefas, interações, apoiadores.
  - **Coordenador:** `dashboardCoordenador` — reclamações, impedimentos, obras, registros.
  - **Outros / não logado:** `dashboardDefault` — visão padrão com totais gerais.

---

## 8. SISTEMA

#### 8.1 Configurações
- **Menu:** Configurações  
- **Rota:** `configuracoes.index` → `/configuracoes`  
- **Controller:** `ConfiguracaoController`

**O que faz:**
- **index:** Exibe e edita configurações do sistema (nome, descrição, email, telefone, endereço, timezone, locale, debug, manutenção, limite de upload, backup automático, notificações). Valores vêm de `config()` e cache.
- **update (POST):** Salva alterações em cache (`config.*`).
- **cache:** View de gestão de cache.
- **limparCache (POST):** Executa `cache:clear`, `config:clear`, `view:clear`, `route:clear`.
- **logs:** Lista arquivos de log em `storage/logs`.
- **downloadLog(filename):** Download de arquivo de log.

---

#### 8.2 Área Administrativa (Layout)
- **Menu:** Área Administrativa  
- **Rota:** `area-administrativa` → `/area-administrativa` (alias de `layout-configs.edit`)  
- **Controller:** `LayoutConfigController`

**O que faz:**
- **edit:** Formulário para configurar **layout**: footer (descrição, copyright), contato (email, telefone, endereço), links (sobre, ajuda, documentação, privacidade, termos, cookies), redes sociais (Facebook, Instagram, WhatsApp, TikTok, YouTube, Twitter).
- **update (PUT):** Persiste em `LayoutConfig` (grupos: footer, navbar, social, contact, links).
- **index:** Lista configurações por grupo.

**Dados principais:** `LayoutConfig`. Usado em **footer**, **navbar** e componentes de layout.

---

#### 8.3 Backup
- **Menu:** Backup  
- **Rota:** `backup.index` → `/backup`  
- **Controller:** `BackupController`

**O que faz:**
- **index:** Lista backups disponíveis (arquivos em `storage/backups`).
- **create (POST):** Gera backup do SQLite (`.dump`) e opcionalmente ZIP dos uploads (`app/public`). Armazena em `storage/backups`.
- **restore (POST):** Restaura banco a partir de arquivo `.sql` enviado.

---

#### 8.4 Usuários
- **Menu:** Usuários  
- **Rota:** `usuarios.index` → `/usuarios`  
- **Controller:** `UsuarioController`

**O que faz:**
- **index:** Lista usuários do sistema paginados.
- **create/store:** Cadastro: nome, email, senha, role (vereador, assessor, coordenador), cargo, ativo.
- **show/edit/update/destroy:** CRUD de usuários. **update** permite alterar senha (opcional).

**Dados principais:** `User`. Define **acesso** e **perfil** (dashboard por role).

---

## Resumo de Relacionamentos e Fluxos

| Origem | Consome / Relaciona |
|--------|---------------------|
| **Interações (CRM)** | Apoiador, Engajamento, Registro, Reclamacao, Tarefa, Obra |
| **Processos** | Unifica Obra, Impedimento, Reclamacao, Solicitacao, Entrega (subtipos) |
| **Calendário** | Encontro, Tarefa |
| **Território** | Apoiador, Bairro, Engajamento |
| **Comunicação** | Apoiador (gera/envia mensagens) |
| **Encontros** | Entidade, User |
| **Contatos de Entidades** | Entidade |
| **Agenda** | Próprio modelo Agenda (compromissos diários) |
| **Dashboard** | Apoiador, Reclamacao, Tarefa, Obra, Registro, Processo |

---

## Pontos de Atenção para Reorganização do Fluxo

1. **Duplicidade conceitual:** **Processos** unifica obras, impedimentos, reclamações, solicitações e entregas, mas esses módulos também existem separados no menu. Vale definir se o fluxo principal é o **Processo** ou os módulos específicos, e onde cada um é usado.
2. **Agenda vs. Encontros vs. Calendário:** **Agenda** = compromissos diários; **Encontros** = reuniões/eventos com entidades; **Calendário** = visão unificada de Encontros + Tarefas. Garantir que os nomes e usos estejam alinhados ao fluxo operacional.
3. **Interações vs. Engajamentos vs. Comunicação:** **Interações** é o CRM que consome engajamentos (e outros); **Comunicação** foca em gerar/enviar mensagens. **Engajamentos** registram interações já realizadas. Confirmar em que momento cada um entra no fluxo.
4. **Projetos de Lei e Leis:** Controllers e views existem; falta implementar persistência e regras de negócio.
5. **Finanças:** Estrutura criada; falta modelagem de dados (receitas, despesas, vínculos) e regras.
6. **Kanban:** Dois pontos de entrada — **Dashboard > Kanban** (`DashboardController`) e **KanbanController** (`/kanban`). Decidir se o menu deve manter só um ou ambos e para que público.

---

## Rotas que não estão no menu (mas existem)

- `registros.*` — Atividades/registros; usados indiretamente via **Interações**.
- `mapeamento.*` — Mapeamento eleitoral (mapa, bairro, metas, relatório).
- `distritos.*` — Distritos de Maricá.
- `projetos.*` — Projetos e ações (modelo diferente de Processo).
- `kanban.*` — Kanban standalone (diferente do dashboard.kanban).
- `dashboard.solicitacoes`, `dashboard.reclamacoes` — Dashboards específicos; não estão no menu.
- `configuracoes.cache`, `configuracoes.logs`, `configuracoes.limpar-cache`, `configuracoes.download-log` — Subfuncionalidades de Configurações.
- Diversas rotas de API (ex.: `api/dashboard/stats`, `api/reclamacoes/chart-data`).

Use este mapa para desenhar fluxos por persona (vereador, assessor, coordenador), por macroprocesso (atendimento, legislação, território, etc.) e para definir o que simplificar, unificar ou descontinuar no menu.
