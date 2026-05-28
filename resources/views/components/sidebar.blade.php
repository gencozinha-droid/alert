<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col overflow-y-auto transition-transform duration-300 ease-in-out"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    style="
        background: linear-gradient(180deg, #EEE7DF 0%, #E5DDD4 60%, #DDD6CE 100%);
        box-shadow: 3px 0 24px rgba(0,0,0,0.07);
        border-right: 1px solid rgba(255,255,255,0.6);
    "
>
    {{-- LOGO --}}
    <div style="
        padding: 1.1rem 1rem 1rem;
        border-bottom: 1px solid rgba(0,0,0,0.07);
        background: rgba(255,255,255,0.38);
        backdrop-filter: blur(8px);
    ">
        <div class="flex items-center gap-2.5">
            <div style="
                width:38px; height:38px; border-radius:10px;
                background: linear-gradient(135deg, #5E7C8D, #4D6977);
                display:flex; align-items:center; justify-content:center;
                box-shadow: 0 3px 10px rgba(94,124,141,0.3);
                flex-shrink:0;
            ">
                <i class="fas fa-shield-alt" style="color:#fff; font-size:.9rem;"></i>
            </div>
            <div>
                <div style="font-size:1.05rem; font-weight:800; color:#3A3735; letter-spacing:-.02em; line-height:1;">ALERT</div>
                <div style="font-size:.65rem; color:#7A7269; font-weight:500; letter-spacing:.04em; text-transform:uppercase;">Gestão Pública</div>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-2 py-3">
        <div id="sidebar-accordion" data-collapse-parent="#sidebar-accordion">

            <!-- 1. GESTÃO DE PESSOAS E COMUNIDADE -->
            <x-accordion-section title="Gestão de Pessoas e Comunidade" icon="users" id="gestao-pessoas" :defaultExpanded="true">
                <!-- Apoiadores e Contatos -->
                <div class="ml-3 pl-2" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-user-friends" style="color:#6A7D8F;"></i>
                        <span>Apoiadores e Contatos</span>
                    </div>

                    <div>
                        <a href="{{ route('apoiadores.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('apoiadores.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-user-friends sidebar-icon"></i>
                            <span class="nav-text">Gestão de Apoiadores</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('interacoes.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('interacoes.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-users-cog sidebar-icon"></i>
                            <span class="nav-text">Gestão de Contatos Gerais</span>
                        </a>
                    </div>
                </div>

                <!-- Entidades e Associações -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-building" style="color:#6A7D8F;"></i>
                        <span>Entidades e Associações</span>
                    </div>

                    <div>
                        <a href="{{ route('entidades.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('entidades.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-building sidebar-icon"></i>
                            <span class="nav-text">Gestão de Entidades</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('contatos-entidades.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('contatos-entidades.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-address-book sidebar-icon"></i>
                            <span class="nav-text">Contatos de Entidades</span>
                        </a>
                    </div>
                </div>

                <!-- Engajamento e Comunicação -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-bullhorn" style="color:#6A7D8F;"></i>
                        <span>Engajamento e Comunicação</span>
                    </div>

                    <div>
                        <a href="{{ route('engajamentos.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('engajamentos.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-bullhorn sidebar-icon"></i>
                            <span class="nav-text">Gestão de Engajamentos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('comunicacao.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('comunicacao.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-comments sidebar-icon"></i>
                            <span class="nav-text">Comunicação</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 2. LEGISLAÇÃO E PROJETOS -->
            <x-accordion-section title="Legislação e Projetos" icon="gavel" id="legislacao-projetos">
                <!-- Ações e Projetos -->
                <div class="ml-3 pl-2" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-cogs" style="color:#6A7D8F;"></i>
                        <span>Ações e Projetos</span>
                    </div>

                    <div>
                        <a href="{{ route('processos.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('processos.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-cogs sidebar-icon"></i>
                            <span class="nav-text">Gestão de Processos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('obras.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('obras.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-building sidebar-icon"></i>
                            <span class="nav-text">Gestão de Obras</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('impedimentos.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('impedimentos.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-stop-circle sidebar-icon"></i>
                            <span class="nav-text">Impedimentos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('entregas.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('entregas.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-truck sidebar-icon"></i>
                            <span class="nav-text">Entregas</span>
                        </a>
                    </div>
                </div>

                <!-- Monitoramento Legislativo -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-file-alt" style="color:#6A7D8F;"></i>
                        <span>Monitoramento Legislativo</span>
                    </div>

                    <div>
                        <a href="{{ route('projetos-lei.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('projetos-lei.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-file-alt sidebar-icon"></i>
                            <span class="nav-text">Projetos de Lei</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('leis.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('leis.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-database sidebar-icon"></i>
                            <span class="nav-text">Base de Dados de Leis</span>
                        </a>
                    </div>
                </div>

                <!-- Eventos e Pautas -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-calendar-alt" style="color:#6A7D8F;"></i>
                        <span>Eventos e Pautas</span>
                    </div>

                    <div>
                        <a href="{{ route('encontros.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('encontros.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-users sidebar-icon"></i>
                            <span class="nav-text">Encontros e Reuniões</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('calendario.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('calendario.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-calendar sidebar-icon"></i>
                            <span class="nav-text">Calendário de Eventos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 3. TERRITÓRIO -->
            <x-accordion-section title="Território" icon="map-marked-alt" id="territorio">
                <div>
                    <a href="{{ route('bairros.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('bairros.*') ? 'sidebar-link-active' : '' }}">
                        <i class="fas fa-map sidebar-icon"></i>
                        <span class="nav-text">Mapeamento de Distritos</span>
                    </a>
                </div>

                <div>
                    <a href="{{ route('territorio.analise') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('territorio.analise') ? 'sidebar-link-active' : '' }}">
                        <i class="fas fa-chart-map sidebar-icon"></i>
                        <span class="nav-text">Análise por Território</span>
                    </a>
                </div>
            </x-accordion-section>

            <!-- 4. AGENDA E DEMANDAS -->
            <x-accordion-section title="Agenda e Demandas" icon="calendar-check" id="agenda-demandas">
                <!-- Agenda Diária -->
                <div class="ml-3 pl-2" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-clock" style="color:#6A7D8F;"></i>
                        <span>Agenda Diária</span>
                    </div>

                    <div>
                        <a href="{{ route('agenda.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('agenda.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-calendar-day sidebar-icon"></i>
                            <span class="nav-text">Compromissos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('agenda.relatorio') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('agenda.relatorio') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-chart-line sidebar-icon"></i>
                            <span class="nav-text">Relatório de Agenda</span>
                        </a>
                    </div>
                </div>

                <!-- Grupos de Ações -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-users-cog" style="color:#6A7D8F;"></i>
                        <span>Grupos de Ações</span>
                    </div>

                    <div>
                        <a href="{{ route('grupo-acoes.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('grupo-acoes.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-tasks sidebar-icon"></i>
                            <span class="nav-text">Gestão de Ações</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('grupo-acoes.relatorio') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('grupo-acoes.relatorio') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-chart-bar sidebar-icon"></i>
                            <span class="nav-text">Relatório de Ações</span>
                        </a>
                    </div>
                </div>

                <!-- Equipe do Gabinete -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-user-tie" style="color:#6A7D8F;"></i>
                        <span>Equipe do Gabinete</span>
                    </div>

                    <div>
                        <a href="{{ route('equipe-gabinete.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('equipe-gabinete.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-users sidebar-icon"></i>
                            <span class="nav-text">Gestão da Equipe</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('equipe-gabinete.relatorio') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('equipe-gabinete.relatorio') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-chart-pie sidebar-icon"></i>
                            <span class="nav-text">Relatório da Equipe</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 5. GESTÃO INTERNA E TAREFAS -->
            <x-accordion-section title="Gestão Interna e Tarefas" icon="cogs" id="gestao-interna">
                <!-- Tarefas e Processos -->
                <div class="ml-3 pl-2" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-tasks" style="color:#6A7D8F;"></i>
                        <span>Tarefas e Processos</span>
                    </div>

                    <div>
                        <a href="{{ route('tarefas.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('tarefas.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-tasks sidebar-icon"></i>
                            <span class="nav-text">Gestão de Tarefas</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('solicitacoes.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('solicitacoes.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-clipboard-list sidebar-icon"></i>
                            <span class="nav-text">Solicitações</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('reclamacoes.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('reclamacoes.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-exclamation-triangle sidebar-icon"></i>
                            <span class="nav-text">Reclamações</span>
                        </a>
                    </div>
                </div>

                <!-- Finanças e Recursos -->
                <div class="ml-3 pl-2 mt-1" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-coins" style="color:#6A7D8F;"></i>
                        <span>Finanças e Recursos</span>
                    </div>

                    <div>
                        <a href="{{ route('financas.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('financas.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-file-alt sidebar-icon"></i>
                            <span class="nav-text">Prestação de Contas</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('portais.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('portais.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-globe sidebar-icon"></i>
                            <span class="nav-text">Portais Públicos</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('secretarias.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('secretarias.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-building sidebar-icon"></i>
                            <span class="nav-text">Secretarias e Órgãos</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 6. ANÁLISES E RELATÓRIOS -->
            <x-accordion-section title="Análises e Relatórios" icon="chart-bar" id="analises-relatorios">
                <div class="ml-3 pl-2" style="border-left: 1px solid rgba(0,0,0,0.08);">
                    <div class="flex items-center gap-2 px-3 py-1" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                        <i class="fas fa-file-alt" style="color:#6A7D8F;"></i>
                        <span>Relatórios</span>
                    </div>

                    <div>
                        <a href="{{ route('relatorios.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('relatorios.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-file-alt sidebar-icon"></i>
                            <span class="nav-text">Relatórios Gerais</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('relatorios-personalizados.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('relatorios-personalizados.*') ? 'sidebar-link-active' : '' }}">
                            <i class="fas fa-star sidebar-icon"></i>
                            <span class="nav-text">Relatórios Personalizados</span>
                        </a>
                    </div>
                </div>
            </x-accordion-section>

            <!-- 7. DASHBOARDS -->
            <x-accordion-section title="Dashboards" icon="tachometer-alt" id="dashboards">
                @if(auth()->user()?->isAssessor())
                <div>
                    <a href="{{ route('dashboard.assessor') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('dashboard.assessor') ? 'sidebar-link-active' : '' }}">
                        <i class="fas fa-user-graduate sidebar-icon"></i>
                        <span class="nav-text">Dashboard Operacional</span>
                    </a>
                </div>
                @endif

                <div>
                    <a href="{{ route('dashboard.analise') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('dashboard.analise') ? 'sidebar-link-active' : '' }}">
                        <i class="fas fa-chart-bar sidebar-icon"></i>
                        <span class="nav-text">Análise de Dados</span>
                    </a>
                </div>

                <div>
                    <a href="{{ route('dashboard.kanban') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('dashboard.kanban') ? 'sidebar-link-active' : '' }}">
                        <i class="fas fa-columns sidebar-icon"></i>
                        <span class="nav-text">Kanban</span>
                    </a>
                </div>
            </x-accordion-section>

        </div>

        <!-- Sistema -->
        <div class="mt-3 pt-3" style="border-top: 1px solid rgba(0,0,0,0.08);">
            <div class="flex items-center gap-2 px-3 py-1.5" style="font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8A8178;">
                <i class="fas fa-cog" style="color:#6A7D8F;"></i>
                <span>Sistema</span>
            </div>

            <div>
                <a href="{{ route('configuracoes.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('configuracoes.*') ? 'sidebar-link-active' : '' }}">
                    <i class="fas fa-cog sidebar-icon"></i>
                    <span class="nav-text">Configurações</span>
                </a>
            </div>

            <div>
                <a href="{{ route('admin.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('admin.*') || request()->routeIs('layout-configs.*') ? 'sidebar-link-active' : '' }}">
                    <i class="fas fa-tools sidebar-icon"></i>
                    <span class="nav-text">Área Administrativa</span>
                </a>
            </div>

            <div>
                <a href="{{ route('banner.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('banner.*') ? 'sidebar-link-active' : '' }}">
                    <i class="fas fa-image sidebar-icon"></i>
                    <span class="nav-text">Banner</span>
                </a>
            </div>

            <div>
                <a href="{{ route('backup.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('backup.*') ? 'sidebar-link-active' : '' }}">
                    <i class="fas fa-database sidebar-icon"></i>
                    <span class="nav-text">Backup</span>
                </a>
            </div>

            <div>
                <a href="{{ route('usuarios.index') }}" class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs('usuarios.*') ? 'sidebar-link-active' : '' }}">
                    <i class="fas fa-user-cog sidebar-icon"></i>
                    <span class="nav-text">Usuários</span>
                </a>
            </div>
        </div>
    </nav>

    <style>
        .sidebar-link {
            color: #4E4A46;
            font-weight: 500;
        }
        .sidebar-link:hover {
            background: rgba(123, 149, 171, 0.18);
            border: 1px solid rgba(120, 140, 160, 0.15);
            color: #3A3735;
        }
        .sidebar-link:not(.sidebar-link-active) {
            border: 1px solid transparent;
        }
        .sidebar-link-active {
            background: linear-gradient(135deg, rgba(94,124,141,0.22), rgba(77,105,119,0.16));
            border: 1px solid rgba(94,124,141,0.28) !important;
            color: #3A3735 !important;
            font-weight: 600;
        }
        .sidebar-icon {
            color: #6A7D8F;
            font-size: .85rem;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-link-active .sidebar-icon {
            color: #5E7C8D;
        }
    </style>
</aside>
