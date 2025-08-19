<!-- Sidebar Component -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3 class="nav-text">ALERT</h3>
    </div>
    
    <nav class="sidebar-nav">
        <!-- Dashboard -->
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </div>

        <!-- Accordion principal para organizar as seções -->
        <div class="accordion" id="sidebar-accordion">
            
            <!-- 1. GESTÃO DE PESSOAS E COMUNIDADE -->
            <x-accordion-section title="Gestão de Pessoas e Comunidade" icon="users" id="gestao-pessoas" :defaultExpanded="true">
                <!-- Apoiadores e Contatos -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-user-friends"></i>
                        <span>Apoiadores e Contatos</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('apoiadores.index') }}" class="nav-link {{ request()->routeIs('apoiadores.*') ? 'active' : '' }}">
                            <i class="fas fa-user-friends"></i>
                            <span class="nav-text">Gestão de Apoiadores</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('interacoes.index') }}" class="nav-link {{ request()->routeIs('interacoes.*') ? 'active' : '' }}">
                            <i class="fas fa-users-cog"></i>
                            <span class="nav-text">Gestão de Contatos Gerais</span>
                        </a>
                    </div>
                </div>

                <!-- Entidades e Associações -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-building"></i>
                        <span>Entidades e Associações</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('entidades.index') }}" class="nav-link {{ request()->routeIs('entidades.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Gestão de Entidades</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('contatos-entidades.index') }}" class="nav-link {{ request()->routeIs('contatos-entidades.*') ? 'active' : '' }}">
                            <i class="fas fa-address-book"></i>
                            <span class="nav-text">Contatos de Entidades</span>
                        </a>
                    </div>
                </div>

                <!-- Engajamento e Comunicação -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-bullhorn"></i>
                        <span>Engajamento e Comunicação</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('engajamentos.index') }}" class="nav-link {{ request()->routeIs('engajamentos.*') ? 'active' : '' }}">
                            <i class="fas fa-bullhorn"></i>
                            <span class="nav-text">Gestão de Engajamentos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('comunicacao.index') }}" class="nav-link {{ request()->routeIs('comunicacao.*') ? 'active' : '' }}">
                            <i class="fas fa-comments"></i>
                            <span class="nav-text">Comunicação</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 2. LEGISLAÇÃO E PROJETOS -->
            <x-accordion-section title="Legislação e Projetos" icon="gavel" id="legislacao-projetos">
                <!-- Ações e Projetos -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-cogs"></i>
                        <span>Ações e Projetos</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('processos.index') }}" class="nav-link {{ request()->routeIs('processos.*') ? 'active' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span class="nav-text">Gestão de Processos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('obras.index') }}" class="nav-link {{ request()->routeIs('obras.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Gestão de Obras</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('impedimentos.index') }}" class="nav-link {{ request()->routeIs('impedimentos.*') ? 'active' : '' }}">
                            <i class="fas fa-stop-circle"></i>
                            <span class="nav-text">Impedimentos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('entregas.index') }}" class="nav-link {{ request()->routeIs('entregas.*') ? 'active' : '' }}">
                            <i class="fas fa-truck"></i>
                            <span class="nav-text">Entregas</span>
                        </a>
                    </div>
                </div>

                <!-- Monitoramento Legislativo -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-file-alt"></i>
                        <span>Monitoramento Legislativo</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('projetos-lei.index') }}" class="nav-link {{ request()->routeIs('projetos-lei.*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Projetos de Lei</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('leis.index') }}" class="nav-link {{ request()->routeIs('leis.*') ? 'active' : '' }}">
                            <i class="fas fa-database"></i>
                            <span class="nav-text">Base de Dados de Leis</span>
                        </a>
                    </div>
                </div>

                <!-- Eventos e Pautas -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Eventos e Pautas</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('encontros.index') }}" class="nav-link {{ request()->routeIs('encontros.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span class="nav-text">Encontros e Reuniões</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('calendario.index') }}" class="nav-link {{ request()->routeIs('calendario.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar"></i>
                            <span class="nav-text">Calendário de Eventos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 3. TERRITÓRIO -->
            <x-accordion-section title="Território" icon="map-marked-alt" id="territorio">
                <div class="nav-item">
                    <a href="{{ route('bairros.index') }}" class="nav-link {{ request()->routeIs('bairros.*') ? 'active' : '' }}">
                        <i class="fas fa-map"></i>
                        <span class="nav-text">Mapeamento de Distritos</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('territorio.analise') }}" class="nav-link {{ request()->routeIs('territorio.analise') ? 'active' : '' }}">
                        <i class="fas fa-chart-map"></i>
                        <span class="nav-text">Análise por Território</span>
                    </a>
                </div>
            </x-accordion-section>

            <!-- 4. AGENDA E DEMANDAS -->
            <x-accordion-section title="Agenda e Demandas" icon="calendar-check" id="agenda-demandas">
                <!-- Agenda Diária -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-clock"></i>
                        <span>Agenda Diária</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('agenda.index') }}" class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                            <i class="fas fa-calendar-day"></i>
                            <span class="nav-text">Compromissos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('agenda.relatorio') }}" class="nav-link {{ request()->routeIs('agenda.relatorio') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            <span class="nav-text">Relatório de Agenda</span>
                        </a>
                    </div>
                </div>

                <!-- Grupos de Ações -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-users-cog"></i>
                        <span>Grupos de Ações</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('grupo-acoes.index') }}" class="nav-link {{ request()->routeIs('grupo-acoes.*') ? 'active' : '' }}">
                            <i class="fas fa-tasks"></i>
                            <span class="nav-text">Gestão de Ações</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('grupo-acoes.relatorio') }}" class="nav-link {{ request()->routeIs('grupo-acoes.relatorio') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span class="nav-text">Relatório de Ações</span>
                        </a>
                    </div>
                </div>

                <!-- Equipe do Gabinete -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-user-tie"></i>
                        <span>Equipe do Gabinete</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('equipe-gabinete.index') }}" class="nav-link {{ request()->routeIs('equipe-gabinete.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span class="nav-text">Gestão da Equipe</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('equipe-gabinete.relatorio') }}" class="nav-link {{ request()->routeIs('equipe-gabinete.relatorio') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span class="nav-text">Relatório da Equipe</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 5. GESTÃO INTERNA E TAREFAS -->
            <x-accordion-section title="Gestão Interna e Tarefas" icon="cogs" id="gestao-interna">
                <!-- Tarefas e Processos -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-tasks"></i>
                        <span>Tarefas e Processos</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('tarefas.index') }}" class="nav-link {{ request()->routeIs('tarefas.*') ? 'active' : '' }}">
                            <i class="fas fa-tasks"></i>
                            <span class="nav-text">Gestão de Tarefas</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('solicitacoes.index') }}" class="nav-link {{ request()->routeIs('solicitacoes.*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list"></i>
                            <span class="nav-text">Solicitações</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('reclamacoes.index') }}" class="nav-link {{ request()->routeIs('reclamacoes.*') ? 'active' : '' }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="nav-text">Reclamações</span>
                        </a>
                    </div>
                </div>

                <!-- Finanças e Recursos -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-coins"></i>
                        <span>Finanças e Recursos</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('financas.index') }}" class="nav-link {{ request()->routeIs('financas.*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Prestação de Contas</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('portais.index') }}" class="nav-link {{ request()->routeIs('portais.*') ? 'active' : '' }}">
                            <i class="fas fa-globe"></i>
                            <span class="nav-text">Portais Públicos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('secretarias.index') }}" class="nav-link {{ request()->routeIs('secretarias.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Secretarias e Órgãos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 6. ANÁLISES E RELATÓRIOS -->
            <x-accordion-section title="Análises e Relatórios" icon="chart-bar" id="analises-relatorios">
                <!-- Relatórios -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-file-alt"></i>
                        <span>Relatórios</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('relatorios.index') }}" class="nav-link {{ request()->routeIs('relatorios.*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Relatórios Gerais</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="{{ route('relatorios-personalizados.index') }}" class="nav-link {{ request()->routeIs('relatorios-personalizados.*') ? 'active' : '' }}">
                            <i class="fas fa-star"></i>
                            <span class="nav-text">Relatórios Personalizados</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 7. DASHBOARDS -->
            <x-accordion-section title="Dashboards" icon="tachometer-alt" id="dashboards">
                <div class="nav-item">
                    <a href="{{ route('dashboard.analise') }}" class="nav-link {{ request()->routeIs('dashboard.analise') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="nav-text">Análise de Dados</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('dashboard.kanban') }}" class="nav-link {{ request()->routeIs('dashboard.kanban') ? 'active' : '' }}">
                        <i class="fas fa-columns"></i>
                        <span class="nav-text">Kanban</span>
                    </a>
                </div>
            </x-accordion-section>

        </div>

        <!-- Configurações e Backup -->
        <div class="nav-section mt-3">
            <div class="nav-section-title">
                <i class="fas fa-cog"></i>
                <span>Sistema</span>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('configuracoes.index') }}" class="nav-link {{ request()->routeIs('configuracoes.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    <span class="nav-text">Configurações</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('backup.index') }}" class="nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}">
                    <i class="fas fa-database"></i>
                    <span class="nav-text">Backup</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i>
                    <span class="nav-text">Usuários</span>
                </a>
            </div>
        </div>
    </nav>
</div> 