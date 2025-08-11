<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="csrf-param" content="_token">
    <title><?php echo $__env->yieldContent('title', 'ALERT - Sistema de Gestão Política'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Variáveis CSS para temas */
        :root {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --secondary-color: #95a5a6;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --body-bg: #ffffff;
            --body-color: #2c3e50;
            --card-bg: #ffffff;
            --card-border: #e9ecef;
            --sidebar-bg: #2c3e50;
            --sidebar-color: #ecf0f1;
            --navbar-bg: #ffffff;
            --navbar-color: #2c3e50;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow-lg: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Tema Escuro */
        [data-bs-theme="dark"] {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --light-color: #343a40;
            --dark-color: #f8f9fa;
            --body-bg: #1c1c1e;
            --body-color: #f8f9fa;
            --card-bg: #2d2d30;
            --card-border: #404040;
            --sidebar-bg: #121212;
            --sidebar-color: #f8f9fa;
            --navbar-bg: #2d2d30;
            --navbar-color: #f8f9fa;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 0.5rem 1rem rgba(0, 0, 0, 0.4);
        }

        /* Aplicação das variáveis */
        body {
            background-color: var(--body-bg);
            color: var(--body-color);
            transition: all 0.3s ease;
        }

        .navbar {
            background-color: var(--navbar-bg) !important;
            color: var(--navbar-color) !important;
            box-shadow: var(--shadow);
        }

        .card {
            background-color: var(--card-bg);
            border-color: var(--card-border);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Sidebar com tema */
        .sidebar {
            background: var(--sidebar-bg) !important;
            color: var(--sidebar-color) !important;
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        /* Sidebar navigation styles */
        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-section {
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 0.5rem;
        }

        .nav-section-title {
            padding: 0.5rem 1rem;
            font-weight: bold;
            color: var(--sidebar-color);
            opacity: 0.9;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .nav-section-title i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }

        .nav-subsection {
            margin-left: 1rem;
            margin-bottom: 0.5rem;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
            padding-left: 0.5rem;
        }

        .nav-subsection-title {
            padding: 0.25rem 1rem;
            font-weight: 600;
            color: var(--sidebar-color);
            opacity: 0.8;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .nav-subsection-title i {
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--sidebar-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            margin: 0 0.5rem;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .nav-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Top navbar styles */
        .top-navbar {
            background: var(--navbar-bg);
            color: var(--navbar-color);
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Toggle button styles */
        .toggle-sidebar {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }

        .toggle-sidebar:hover {
            background: var(--primary-hover);
            transform: scale(1.1);
        }

        /* User info styles */
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Sidebar toggle functionality */
        .sidebar.collapsed {
            width: 70px !important;
        }

        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .sidebar-header h3,
        .sidebar.collapsed .nav-section-title span,
        .sidebar.collapsed .nav-subsection-title span {
            display: none !important;
        }

        .sidebar.collapsed .nav-item {
            text-align: center;
        }

        .sidebar.collapsed .nav-link {
            padding: 0.75rem 0.5rem;
            justify-content: center;
        }

        .sidebar.collapsed .nav-section-title,
        .sidebar.collapsed .nav-subsection-title {
            text-align: center;
            padding: 0.5rem;
        }

        .sidebar.collapsed .nav-section-title i,
        .sidebar.collapsed .nav-subsection-title i {
            margin: 0;
            font-size: 1.2rem;
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.2rem;
        }

        /* Main content adjustments */
        .main-content {
            margin-left: 280px;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        /* Toggle de tema */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            background: var(--primary-color);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: var(--primary-hover);
            transform: scale(1.1);
        }

        /* Cards informativos por status */
        .card-status-pendente {
            border-left: 4px solid var(--warning-color);
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%);
        }

        .card-status-em_andamento {
            border-left: 4px solid var(--primary-color);
            background: linear-gradient(135deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        }

        .card-status-concluido {
            border-left: 4px solid var(--success-color);
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1) 0%, rgba(39, 174, 96, 0.05) 100%);
        }

        .card-status-recusado {
            border-left: 4px solid var(--danger-color);
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.05) 100%);
        }

        .card-status-cancelado {
            border-left: 4px solid var(--secondary-color);
            background: linear-gradient(135deg, rgba(108, 117, 125, 0.1) 0%, rgba(108, 117, 125, 0.05) 100%);
        }

        /* Badges de status */
        .badge-status-pendente {
            background-color: var(--warning-color) !important;
            color: #000 !important;
        }

        .badge-status-em_andamento {
            background-color: var(--primary-color) !important;
            color: white !important;
        }

        .badge-status-concluido {
            background-color: var(--success-color) !important;
            color: white !important;
        }

        .badge-status-recusado {
            background-color: var(--danger-color) !important;
            color: white !important;
        }

        .badge-status-cancelado {
            background-color: var(--secondary-color) !important;
            color: white !important;
        }

        /* Modais com preview */
        .modal-preview {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .modal-preview .status-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Animações suaves */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Quick Actions melhoradas */
        .quick-actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1040;
        }

        .quick-action-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            border: none;
            box-shadow: var(--shadow-lg);
            margin-bottom: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .quick-action-btn:hover {
            background: var(--primary-hover);
            transform: scale(1.1);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .main-content.expanded {
                margin-left: 0;
            }
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="toggle-sidebar me-3" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h4>
            </div>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                </div>
                <div>
                    <div class="fw-bold"><?php echo e(auth()->user()->name); ?></div>
                    <small class="text-muted"><?php echo e(auth()->user()->email); ?></small>
                    <div class="mt-1">
                        <span class="badge bg-<?php echo e(auth()->user()->getRoleColor()); ?>">
                            <i class="<?php echo e(auth()->user()->getRoleIcon()); ?> me-1"></i>
                            <?php echo e(auth()->user()->getRoleLabel()); ?>

                        </span>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;" id="logoutForm">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza que deseja sair do sistema?')">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Configuração CSRF para AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Configuração para fetch API
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        if (typeof window.fetch !== 'undefined') {
            const originalFetch = window.fetch;
            window.fetch = function(url, options = {}) {
                if (options.method && options.method.toUpperCase() !== 'GET') {
                    options.headers = {
                        ...options.headers,
                        'X-CSRF-TOKEN': csrfToken
                    };
                }
                return originalFetch(url, options);
            };
        }
        
        // Função para regenerar token CSRF
        function refreshCsrfToken() {
            fetch('/csrf-token', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
                // Atualizar todas as variáveis que usam o token
                window.csrfToken = data.token;
            })
            .catch(error => console.error('Erro ao atualizar CSRF token:', error));
        }
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile sidebar toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/layouts/app.blade.php ENDPATH**/ ?>