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
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </div>

        <!-- 1. GESTÃO DE PESSOAS E COMUNIDADE -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-users"></i>
                <span>Gestão de Pessoas e Comunidade</span>
            </div>
            
            <!-- Apoiadores e Contatos -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-user-friends"></i>
                    <span>Apoiadores e Contatos</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('apoiadores.index')); ?>" class="nav-link <?php echo e(request()->routeIs('apoiadores.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-friends"></i>
                        <span class="nav-text">Gestão de Apoiadores</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('interacoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('interacoes.*') ? 'active' : ''); ?>">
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
                    <a href="<?php echo e(route('entidades.index')); ?>" class="nav-link <?php echo e(request()->routeIs('entidades.*') ? 'active' : ''); ?>">
                        <i class="fas fa-building"></i>
                        <span class="nav-text">Cadastro e Gestão de Entidades</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('contatos-entidades.index')); ?>" class="nav-link <?php echo e(request()->routeIs('contatos-entidades.*') ? 'active' : ''); ?>">
                        <i class="fas fa-address-book"></i>
                        <span class="nav-text">Contatos de Entidades</span>
                    </a>
                </div>
            </div>

            <!-- Comunicação e Atendimento -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-comments"></i>
                    <span>Comunicação e Atendimento</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('reclamacoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reclamacoes.*') ? 'active' : ''); ?>">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="nav-text">Reclamações</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('solicitacoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('solicitacoes.*') ? 'active' : ''); ?>">
                        <i class="fas fa-clipboard-list"></i>
                        <span class="nav-text">Solicitações</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('comunicacao.index')); ?>" class="nav-link <?php echo e(request()->routeIs('comunicacao.*') ? 'active' : ''); ?>">
                        <i class="fab fa-whatsapp"></i>
                        <span class="nav-text">Mensagens WhatsApp</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('engajamentos.index')); ?>" class="nav-link <?php echo e(request()->routeIs('engajamentos.*') ? 'active' : ''); ?>">
                        <i class="fas fa-bullhorn"></i>
                        <span class="nav-text">Engajamento</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. LEGISLAÇÃO E PROJETOS -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-gavel"></i>
                <span>Legislação e Projetos</span>
            </div>
            
            <!-- Ações e Projetos -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-cogs"></i>
                    <span>Ações e Projetos</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('processos.index')); ?>" class="nav-link <?php echo e(request()->routeIs('processos.*') ? 'active' : ''); ?>">
                        <i class="fas fa-cogs"></i>
                        <span class="nav-text">Gestão de Processos</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('obras.index')); ?>" class="nav-link <?php echo e(request()->routeIs('obras.*') ? 'active' : ''); ?>">
                        <i class="fas fa-building"></i>
                        <span class="nav-text">Gestão de Obras</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('impedimentos.index')); ?>" class="nav-link <?php echo e(request()->routeIs('impedimentos.*') ? 'active' : ''); ?>">
                        <i class="fas fa-stop-circle"></i>
                        <span class="nav-text">Impedimentos</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('entregas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('entregas.*') ? 'active' : ''); ?>">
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
                    <a href="<?php echo e(route('projetos-lei.index')); ?>" class="nav-link <?php echo e(request()->routeIs('projetos-lei.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-alt"></i>
                        <span class="nav-text">Projetos de Lei</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('leis.index')); ?>" class="nav-link <?php echo e(request()->routeIs('leis.*') ? 'active' : ''); ?>">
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
                    <a href="<?php echo e(route('encontros.index')); ?>" class="nav-link <?php echo e(request()->routeIs('encontros.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">Encontros e Reuniões</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('calendario.index')); ?>" class="nav-link <?php echo e(request()->routeIs('calendario.*') ? 'active' : ''); ?>">
                        <i class="fas fa-calendar"></i>
                        <span class="nav-text">Calendário de Eventos</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- 3. TERRITÓRIO -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-map-marked-alt"></i>
                <span>Território</span>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo e(route('bairros.index')); ?>" class="nav-link <?php echo e(request()->routeIs('bairros.*') ? 'active' : ''); ?>">
                    <i class="fas fa-map"></i>
                    <span class="nav-text">Mapeamento de Distritos</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="<?php echo e(route('territorio.analise')); ?>" class="nav-link <?php echo e(request()->routeIs('territorio.analise') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-map"></i>
                    <span class="nav-text">Análise por Território</span>
                </a>
            </div>
        </div>

        <!-- 4. AGENDA E DEMANDAS -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-calendar-check"></i>
                <span>Agenda e Demandas</span>
            </div>
            
            <!-- Agenda Diária -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-clock"></i>
                    <span>Agenda Diária</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('agenda.index')); ?>" class="nav-link <?php echo e(request()->routeIs('agenda.*') ? 'active' : ''); ?>">
                        <i class="fas fa-calendar-day"></i>
                        <span class="nav-text">Compromissos</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('agenda.relatorio')); ?>" class="nav-link <?php echo e(request()->routeIs('agenda.relatorio') ? 'active' : ''); ?>">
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
                    <a href="<?php echo e(route('grupo-acoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('grupo-acoes.*') ? 'active' : ''); ?>">
                        <i class="fas fa-tasks"></i>
                        <span class="nav-text">Gestão de Ações</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('grupo-acoes.relatorio')); ?>" class="nav-link <?php echo e(request()->routeIs('grupo-acoes.relatorio') ? 'active' : ''); ?>">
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
                    <a href="<?php echo e(route('equipe-gabinete.index')); ?>" class="nav-link <?php echo e(request()->routeIs('equipe-gabinete.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">Gestão da Equipe</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('equipe-gabinete.relatorio')); ?>" class="nav-link <?php echo e(request()->routeIs('equipe-gabinete.relatorio') ? 'active' : ''); ?>">
                        <i class="fas fa-chart-pie"></i>
                        <span class="nav-text">Relatório da Equipe</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 5. GESTÃO INTERNA E TAREFAS -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-tasks"></i>
                <span>Gestão Interna e Tarefas</span>
            </div>
            
            <!-- Organização e Tarefas -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-list"></i>
                    <span>Organização e Tarefas</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('tarefas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('tarefas.*') ? 'active' : ''); ?>">
                        <i class="fas fa-columns"></i>
                        <span class="nav-text">Kanban (Tarefas)</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('tarefas.lista')); ?>" class="nav-link <?php echo e(request()->routeIs('tarefas.lista') ? 'active' : ''); ?>">
                        <i class="fas fa-list"></i>
                        <span class="nav-text">Lista de Tarefas</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('calendario.index')); ?>" class="nav-link <?php echo e(request()->routeIs('calendario.*') ? 'active' : ''); ?>">
                        <i class="fas fa-calendar"></i>
                        <span class="nav-text">Calendário Geral</span>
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
                    <a href="<?php echo e(route('financas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('financas.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-alt"></i>
                        <span class="nav-text">Prestação de Contas</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('portais.index')); ?>" class="nav-link <?php echo e(request()->routeIs('portais.*') ? 'active' : ''); ?>">
                        <i class="fas fa-globe"></i>
                        <span class="nav-text">Portais Públicos</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('secretarias.index')); ?>" class="nav-link <?php echo e(request()->routeIs('secretarias.*') ? 'active' : ''); ?>">
                        <i class="fas fa-building"></i>
                        <span class="nav-text">Secretarias e Órgãos</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 6. ANÁLISES E RELATÓRIOS -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-chart-bar"></i>
                <span>Análises e Relatórios</span>
            </div>
            
            <!-- Relatórios -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-file-alt"></i>
                    <span>Relatórios</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('relatorios.index')); ?>" class="nav-link <?php echo e(request()->routeIs('relatorios.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-alt"></i>
                        <span class="nav-text">Relatórios Gerais</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('relatorios-personalizados.index')); ?>" class="nav-link <?php echo e(request()->routeIs('relatorios-personalizados.*') ? 'active' : ''); ?>">
                        <i class="fas fa-star"></i>
                        <span class="nav-text">Relatórios Personalizados</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- 7. DASHBOARDS -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboards</span>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo e(route('dashboard.analise')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.analise') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span class="nav-text">Análise de Dados</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="<?php echo e(route('dashboard.solicitacoes')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.solicitacoes') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span class="nav-text">Análise de Solicitações</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="<?php echo e(route('dashboard.reclamacoes')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.reclamacoes') ? 'active' : ''); ?>">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span class="nav-text">Análise de Reclamações</span>
                </a>
            </div>
        </div>

        <!-- 8. CONFIGURAÇÕES -->
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-cog"></i>
                <span>Configurações</span>
            </div>
            
            <!-- Administração -->
            <div class="nav-subsection">
                <div class="nav-subsection-title">
                    <i class="fas fa-users"></i>
                    <span>Administração</span>
                </div>
                
                <div class="nav-item">
                    <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-link <?php echo e(request()->routeIs('usuarios.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">Gestão de Usuários</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('bairros.index')); ?>" class="nav-link <?php echo e(request()->routeIs('bairros.*') ? 'active' : ''); ?>">
                        <i class="fas fa-map-marker-alt"></i>
                        <span class="nav-text">Gestão de Bairros</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('configuracoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('configuracoes.*') ? 'active' : ''); ?>">
                        <i class="fas fa-cogs"></i>
                        <span class="nav-text">Configurações Gerais</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('backup.index')); ?>" class="nav-link <?php echo e(request()->routeIs('backup.*') ? 'active' : ''); ?>">
                        <i class="fas fa-database"></i>
                        <span class="nav-text">Backup e Restauração</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</div> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/components/sidebar.blade.php ENDPATH**/ ?>