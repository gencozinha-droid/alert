<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col overflow-y-auto bg-gradient-to-b from-slate-800 to-slate-900 text-slate-100 shadow-xl transition-transform duration-300 ease-in-out"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="border-b border-white/10 px-4 py-4">
        <div class="flex items-center gap-2 text-lg font-bold text-white">
            <i class="fas fa-shield-alt text-alert-primary"></i>
            <span>ALERT</span>
        </div>
    </div>

    <nav class="flex-1 px-2 py-3">
        <div id="sidebar-accordion" data-collapse-parent="#sidebar-accordion">
            
            <!-- 1. GESTÃO DE PESSOAS E COMUNIDADE -->
            <x-accordion-section title="Gestão de Pessoas e Comunidade" icon="users" id="gestao-pessoas" :defaultExpanded="true">
                <!-- Apoiadores e Contatos -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-user-friends"></i>
                        <span>Apoiadores e Contatos</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('apoiadores.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('apoiadores.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-user-friends"></i>
                            <span class="nav-text">Gestão de Apoiadores</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('interacoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('interacoes.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-users-cog"></i>
                            <span class="nav-text">Gestão de Contatos Gerais</span>
                        </a>
                    </div>
                </div>

                <!-- Entidades e Associações -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-building"></i>
                        <span>Entidades e Associações</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('entidades.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('entidades.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Gestão de Entidades</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('contatos-entidades.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('contatos-entidades.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-address-book"></i>
                            <span class="nav-text">Contatos de Entidades</span>
                        </a>
                    </div>
                </div>

                <!-- Engajamento e Comunicação -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-bullhorn"></i>
                        <span>Engajamento e Comunicação</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('engajamentos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('engajamentos.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-bullhorn"></i>
                            <span class="nav-text">Gestão de Engajamentos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('comunicacao.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('comunicacao.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-comments"></i>
                            <span class="nav-text">Comunicação</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 2. LEGISLAÇÃO E PROJETOS -->
            <x-accordion-section title="Legislação e Projetos" icon="gavel" id="legislacao-projetos">
                <!-- Ações e Projetos -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-cogs"></i>
                        <span>Ações e Projetos</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('processos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('processos.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-cogs"></i>
                            <span class="nav-text">Gestão de Processos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('obras.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('obras.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Gestão de Obras</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('impedimentos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('impedimentos.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-stop-circle"></i>
                            <span class="nav-text">Impedimentos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('entregas.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('entregas.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-truck"></i>
                            <span class="nav-text">Entregas</span>
                        </a>
                    </div>
                </div>

                <!-- Monitoramento Legislativo -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-file-alt"></i>
                        <span>Monitoramento Legislativo</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('projetos-lei.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('projetos-lei.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Projetos de Lei</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('leis.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('leis.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-database"></i>
                            <span class="nav-text">Base de Dados de Leis</span>
                        </a>
                    </div>
                </div>

                <!-- Eventos e Pautas -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Eventos e Pautas</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('encontros.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('encontros.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-users"></i>
                            <span class="nav-text">Encontros e Reuniões</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('calendario.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('calendario.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-calendar"></i>
                            <span class="nav-text">Calendário de Eventos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 3. TERRITÓRIO -->
            <x-accordion-section title="Território" icon="map-marked-alt" id="territorio">
                <div>
                    <a href="{{ route('bairros.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('bairros.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas fa-map"></i>
                        <span class="nav-text">Mapeamento de Distritos</span>
                    </a>
                </div>

                <div>
                    <a href="{{ route('territorio.analise') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('territorio.analise') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas fa-chart-map"></i>
                        <span class="nav-text">Análise por Território</span>
                    </a>
                </div>
            </x-accordion-section>

            <!-- 4. AGENDA E DEMANDAS -->
            <x-accordion-section title="Agenda e Demandas" icon="calendar-check" id="agenda-demandas">
                <!-- Agenda Diária -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-clock"></i>
                        <span>Agenda Diária</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('agenda.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('agenda.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-calendar-day"></i>
                            <span class="nav-text">Compromissos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('agenda.relatorio') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('agenda.relatorio') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-chart-line"></i>
                            <span class="nav-text">Relatório de Agenda</span>
                        </a>
                    </div>
                </div>

                <!-- Grupos de Ações -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-users-cog"></i>
                        <span>Grupos de Ações</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('grupo-acoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('grupo-acoes.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-tasks"></i>
                            <span class="nav-text">Gestão de Ações</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('grupo-acoes.relatorio') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('grupo-acoes.relatorio') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span class="nav-text">Relatório de Ações</span>
                        </a>
                    </div>
                </div>

                <!-- Equipe do Gabinete -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-user-tie"></i>
                        <span>Equipe do Gabinete</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('equipe-gabinete.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('equipe-gabinete.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-users"></i>
                            <span class="nav-text">Gestão da Equipe</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('equipe-gabinete.relatorio') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('equipe-gabinete.relatorio') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span class="nav-text">Relatório da Equipe</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 5. GESTÃO INTERNA E TAREFAS -->
            <x-accordion-section title="Gestão Interna e Tarefas" icon="cogs" id="gestao-interna">
                <!-- Tarefas e Processos -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-tasks"></i>
                        <span>Tarefas e Processos</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('tarefas.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('tarefas.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-tasks"></i>
                            <span class="nav-text">Gestão de Tarefas</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('solicitacoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('solicitacoes.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-clipboard-list"></i>
                            <span class="nav-text">Solicitações</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('reclamacoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('reclamacoes.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="nav-text">Reclamações</span>
                        </a>
                    </div>
                </div>

                <!-- Finanças e Recursos -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-coins"></i>
                        <span>Finanças e Recursos</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('financas.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('financas.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Prestação de Contas</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('portais.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('portais.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-globe"></i>
                            <span class="nav-text">Portais Públicos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('secretarias.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('secretarias.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-building"></i>
                            <span class="nav-text">Secretarias e Órgãos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 6. ANÁLISES E RELATÓRIOS -->
            <x-accordion-section title="Análises e Relatórios" icon="chart-bar" id="analises-relatorios">
                <!-- Relatórios -->
                <div class="ml-3 border-l border-white/10 pl-2">
                    <div class="flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase text-slate-400">
                        <i class="fas fa-file-alt"></i>
                        <span>Relatórios</span>
                    </div>
                    
                    <div>
                        <a href="{{ route('relatorios.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('relatorios.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-file-alt"></i>
                            <span class="nav-text">Relatórios Gerais</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('relatorios-personalizados.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('relatorios-personalizados.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fas fa-star"></i>
                            <span class="nav-text">Relatórios Personalizados</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 7. DASHBOARDS -->
            <x-accordion-section title="Dashboards" icon="tachometer-alt" id="dashboards">
                <div>
                    <a href="{{ route('dashboard.analise') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('dashboard.analise') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="nav-text">Análise de Dados</span>
                    </a>
                </div>

                <div>
                    <a href="{{ route('dashboard.kanban') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('dashboard.kanban') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas fa-columns"></i>
                        <span class="nav-text">Kanban</span>
                    </a>
                </div>
            </x-accordion-section>

        </div>

        <!-- Configurações e Backup -->
        <div class="mt-4 border-t border-white/10 pt-4">
            <div class="flex items-center gap-2 px-3 py-2 text-xs font-bold uppercase tracking-wide text-slate-400">
                <i class="fas fa-cog"></i>
                <span>Sistema</span>
            </div>
            
            <div>
                <a href="{{ route('configuracoes.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('configuracoes.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-cog"></i>
                    <span class="nav-text">Configurações</span>
                </a>
            </div>

            <div>
                <a href="{{ route('area-administrativa') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('area-administrativa') || request()->routeIs('layout-configs.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-palette"></i>
                    <span class="nav-text">Área Administrativa</span>
                </a>
            </div>

            <div>
                <a href="{{ route('backup.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('backup.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-database"></i>
                    <span class="nav-text">Backup</span>
                </a>
            </div>

            <div>
                <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('usuarios.*') ? 'bg-alert-primary text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-user-cog"></i>
                    <span class="nav-text">Usuários</span>
                </a>
            </div>
        </div>
    </nav>
</aside>
