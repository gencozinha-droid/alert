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

        <!-- Accordion principal para organizar as seções -->
        <div class="accordion" id="sidebar-accordion">
            
            <!-- 1. GESTÃO DE PESSOAS E COMUNIDADE -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Gestão de Pessoas e Comunidade','icon' => 'users','id' => 'gestao-pessoas','defaultExpanded' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Gestão de Pessoas e Comunidade','icon' => 'users','id' => 'gestao-pessoas','defaultExpanded' => true]); ?>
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
                            <span class="nav-text">Gestão de Entidades</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('contatos-entidades.index')); ?>" class="nav-link <?php echo e(request()->routeIs('contatos-entidades.*') ? 'active' : ''); ?>">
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
                        <a href="<?php echo e(route('engajamentos.index')); ?>" class="nav-link <?php echo e(request()->routeIs('engajamentos.*') ? 'active' : ''); ?>">
                            <i class="fas fa-bullhorn"></i>
                            <span class="nav-text">Gestão de Engajamentos</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('comunicacao.index')); ?>" class="nav-link <?php echo e(request()->routeIs('comunicacao.*') ? 'active' : ''); ?>">
                            <i class="fas fa-comments"></i>
                            <span class="nav-text">Comunicação</span>
                        </a>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 2. LEGISLAÇÃO E PROJETOS -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Legislação e Projetos','icon' => 'gavel','id' => 'legislacao-projetos']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Legislação e Projetos','icon' => 'gavel','id' => 'legislacao-projetos']); ?>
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 3. TERRITÓRIO -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Território','icon' => 'map-marked-alt','id' => 'territorio']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Território','icon' => 'map-marked-alt','id' => 'territorio']); ?>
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 4. AGENDA E DEMANDAS -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Agenda e Demandas','icon' => 'calendar-check','id' => 'agenda-demandas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Agenda e Demandas','icon' => 'calendar-check','id' => 'agenda-demandas']); ?>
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 5. GESTÃO INTERNA E TAREFAS -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Gestão Interna e Tarefas','icon' => 'cogs','id' => 'gestao-interna']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Gestão Interna e Tarefas','icon' => 'cogs','id' => 'gestao-interna']); ?>
                <!-- Tarefas e Processos -->
                <div class="nav-subsection">
                    <div class="nav-subsection-title">
                        <i class="fas fa-tasks"></i>
                        <span>Tarefas e Processos</span>
                    </div>
                    
                    <div class="nav-item">
                        <a href="<?php echo e(route('tarefas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('tarefas.*') ? 'active' : ''); ?>">
                            <i class="fas fa-tasks"></i>
                            <span class="nav-text">Gestão de Tarefas</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('solicitacoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('solicitacoes.*') ? 'active' : ''); ?>">
                            <i class="fas fa-clipboard-list"></i>
                            <span class="nav-text">Solicitações</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="<?php echo e(route('reclamacoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reclamacoes.*') ? 'active' : ''); ?>">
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 6. ANÁLISES E RELATÓRIOS -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Análises e Relatórios','icon' => 'chart-bar','id' => 'analises-relatorios']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Análises e Relatórios','icon' => 'chart-bar','id' => 'analises-relatorios']); ?>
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

            <!-- 7. DASHBOARDS -->
            <?php if (isset($component)) { $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-section','data' => ['title' => 'Dashboards','icon' => 'tachometer-alt','id' => 'dashboards']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('accordion-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboards','icon' => 'tachometer-alt','id' => 'dashboards']); ?>
                <div class="nav-item">
                    <a href="<?php echo e(route('dashboard.analise')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.analise') ? 'active' : ''); ?>">
                        <i class="fas fa-chart-bar"></i>
                        <span class="nav-text">Análise de Dados</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="<?php echo e(route('dashboard.kanban')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard.kanban') ? 'active' : ''); ?>">
                        <i class="fas fa-columns"></i>
                        <span class="nav-text">Kanban</span>
                    </a>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $attributes = $__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__attributesOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4)): ?>
<?php $component = $__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4; ?>
<?php unset($__componentOriginalcaa10005d418b3a0a6ea2520ac5f11c4); ?>
<?php endif; ?>

        </div>

        <!-- Configurações e Backup -->
        <div class="nav-section mt-3">
            <div class="nav-section-title">
                <i class="fas fa-cog"></i>
                <span>Sistema</span>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo e(route('configuracoes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('configuracoes.*') ? 'active' : ''); ?>">
                    <i class="fas fa-cog"></i>
                    <span class="nav-text">Configurações</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="<?php echo e(route('backup.index')); ?>" class="nav-link <?php echo e(request()->routeIs('backup.*') ? 'active' : ''); ?>">
                    <i class="fas fa-database"></i>
                    <span class="nav-text">Backup</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-link <?php echo e(request()->routeIs('usuarios.*') ? 'active' : ''); ?>">
                    <i class="fas fa-user-cog"></i>
                    <span class="nav-text">Usuários</span>
                </a>
            </div>
        </div>
    </nav>
</div> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/components/sidebar.blade.php ENDPATH**/ ?>